-- Reviews, provider ratings, and public testimonials for the homepage.

create table if not exists public.reviews (
  id uuid primary key default gen_random_uuid(),
  order_id uuid not null unique references public.orders (id) on delete cascade,
  customer_id uuid not null references public.profiles (id) on delete cascade,
  provider_id uuid not null references public.providers (id) on delete cascade,
  rating smallint not null check (rating between 1 and 5),
  comment text check (comment is null or char_length(comment) <= 1000),
  created_at timestamptz not null default now(),
  updated_at timestamptz not null default now()
);

create index if not exists reviews_provider_idx
  on public.reviews (provider_id, created_at desc);

alter table public.reviews enable row level security;

revoke all on table public.reviews from anon, authenticated;
grant select (id, provider_id, rating, comment, created_at)
  on table public.reviews to anon, authenticated;
grant insert on table public.reviews to authenticated;
grant update (rating, comment, updated_at) on table public.reviews to authenticated;

drop policy if exists "Public can read reviews for approved providers"
  on public.reviews;
create policy "Public can read reviews for approved providers"
  on public.reviews for select to anon, authenticated
  using (
    exists (
      select 1
      from public.providers
      where providers.id = reviews.provider_id
        and providers.status = 'approved'
    )
  );

drop policy if exists "Customers can review their completed orders"
  on public.reviews;
create policy "Customers can review their completed orders"
  on public.reviews for insert to authenticated
  with check (
    customer_id = (select auth.uid())
    and exists (
      select 1
      from public.orders
      where orders.id = reviews.order_id
        and orders.customer_id = (select auth.uid())
        and orders.provider_id = reviews.provider_id
        and orders.status = 'completed'
    )
  );

drop policy if exists "Customers can update their own reviews"
  on public.reviews;
create policy "Customers can update their own reviews"
  on public.reviews for update to authenticated
  using (customer_id = (select auth.uid()))
  with check (customer_id = (select auth.uid()));

create or replace function public.touch_review_updated_at()
returns trigger
language plpgsql
set search_path = ''
as $$
begin
  new.updated_at = now();
  return new;
end;
$$;

revoke all on function public.touch_review_updated_at() from public, anon, authenticated;

drop trigger if exists touch_review_updated_at on public.reviews;
create trigger touch_review_updated_at
  before update on public.reviews
  for each row execute function public.touch_review_updated_at();

-- The catalog now also returns provider rating aggregates. The return type
-- changes, so the existing function must be dropped before it is recreated.
drop function if exists public.search_public_services(text, text);

create function public.search_public_services(
  p_search_term text default '',
  p_category_slug text default null
)
returns table (
  id uuid,
  title text,
  description text,
  base_price numeric,
  provider_id uuid,
  display_name text,
  business_name text,
  provider_location text,
  category_name text,
  category_slug text,
  rating_average numeric,
  review_count bigint,
  total_count bigint
)
language sql
stable
security invoker
set search_path = ''
as $$
  select
    services.id,
    services.title,
    services.description,
    services.base_price,
    providers.id,
    providers.display_name,
    providers.business_name,
    providers.location,
    categories.name,
    categories.slug,
    review_stats.rating_average,
    coalesce(review_stats.review_count, 0),
    count(*) over ()
  from public.services
  join public.providers on providers.id = services.provider_id
  left join public.categories on categories.id = services.category_id
  left join lateral (
    select
      round(avg(reviews.rating)::numeric, 1) as rating_average,
      count(*)::bigint as review_count
    from public.reviews
    where reviews.provider_id = providers.id
  ) as review_stats on true
  where services.status = 'active'
    and providers.status = 'approved'
    and (
      p_category_slug is null
      or categories.slug = p_category_slug
    )
    and (
      coalesce(trim(p_search_term), '') = ''
      or strpos(
        lower(concat_ws(
          ' ',
          services.title,
          services.description,
          providers.display_name,
          providers.business_name,
          providers.location,
          categories.name
        )),
        lower(trim(p_search_term))
      ) > 0
    )
  order by services.title
  limit 100;
$$;

revoke all on function public.search_public_services(text, text)
  from public, anon, authenticated;
grant execute on function public.search_public_services(text, text)
  to anon, authenticated;

-- Used by the homepage testimonial section. Runs as definer so anonymous
-- visitors can read reviews without direct access to customer profile rows.
create or replace function public.list_public_reviews(p_limit integer default 3)
returns table (
  id uuid,
  provider_id uuid,
  provider_name text,
  reviewer_name text,
  rating smallint,
  comment text,
  created_at timestamptz
)
language sql
stable
security definer
set search_path = ''
as $$
  select
    reviews.id,
    reviews.provider_id,
    coalesce(nullif(providers.business_name, ''), providers.display_name),
    coalesce(
      nullif(split_part(profiles.full_name, ' ', 1), ''),
      'Pelanggan Jasa Kita'
    ),
    reviews.rating,
    reviews.comment,
    reviews.created_at
  from public.reviews
  join public.providers on providers.id = reviews.provider_id
  join public.profiles on profiles.id = reviews.customer_id
  where providers.status = 'approved'
    and reviews.rating >= 4
    and coalesce(trim(reviews.comment), '') <> ''
  order by reviews.created_at desc
  limit least(greatest(coalesce(p_limit, 3), 1), 12);
$$;

revoke all on function public.list_public_reviews(integer)
  from public, anon, authenticated;
grant execute on function public.list_public_reviews(integer)
  to anon, authenticated;
