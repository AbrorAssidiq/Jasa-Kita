create extension if not exists pgcrypto;

create table public.profiles (
  id uuid primary key references auth.users (id) on delete cascade,
  full_name text not null default '' check (char_length(full_name) <= 120),
  phone text check (phone is null or char_length(phone) <= 30),
  location text check (location is null or char_length(location) <= 120),
  role text not null default 'customer'
    check (role in ('customer', 'provider', 'admin')),
  created_at timestamptz not null default now()
);

create table public.providers (
  id uuid primary key default gen_random_uuid(),
  user_id uuid not null unique references public.profiles (id) on delete cascade,
  display_name text not null,
  business_name text,
  location text,
  status text not null default 'pending'
    check (status in ('pending', 'approved', 'rejected')),
  created_at timestamptz not null default now()
);

create table public.categories (
  id uuid primary key default gen_random_uuid(),
  name text not null,
  slug text not null unique,
  description text,
  created_at timestamptz not null default now()
);

create table public.services (
  id uuid primary key default gen_random_uuid(),
  provider_id uuid not null references public.providers (id) on delete cascade,
  category_id uuid references public.categories (id) on delete set null,
  title text not null,
  description text,
  base_price numeric(14, 2) not null default 0 check (base_price >= 0),
  status text not null default 'draft'
    check (status in ('draft', 'active', 'paused')),
  created_at timestamptz not null default now()
);

create table public.orders (
  id uuid primary key default gen_random_uuid(),
  customer_id uuid not null references public.profiles (id),
  provider_id uuid not null references public.providers (id),
  service_id uuid not null references public.services (id),
  service_title text not null,
  provider_name text not null,
  provider_location text,
  category_name text,
  description text not null check (char_length(description) between 10 and 1000),
  service_location text not null check (char_length(service_location) between 1 and 200),
  scheduled_for date,
  total numeric(14, 2) not null check (total >= 0),
  status text not null default 'waiting_provider'
    check (status in ('waiting_provider', 'accepted', 'in_progress', 'completed', 'cancelled')),
  created_at timestamptz not null default now()
);

create index services_public_catalog_idx
  on public.services (category_id, created_at desc)
  where status = 'active';
create index orders_customer_history_idx
  on public.orders (customer_id, created_at desc);
create index orders_provider_history_idx
  on public.orders (provider_id, created_at desc);

alter table public.profiles enable row level security;
alter table public.providers enable row level security;
alter table public.categories enable row level security;
alter table public.services enable row level security;
alter table public.orders enable row level security;

revoke all on table public.profiles, public.providers, public.categories,
  public.services, public.orders from anon, authenticated;

grant select on table public.categories, public.services to anon, authenticated;
grant select (id, display_name, business_name, location, status)
  on table public.providers to anon, authenticated;
grant select on table public.profiles, public.orders to authenticated;
grant update (full_name, phone, location) on table public.profiles to authenticated;
grant insert (customer_id, provider_id, service_id, description, service_location, scheduled_for, total)
  on table public.orders to authenticated;

create policy "Customers can read their own profile"
  on public.profiles for select to authenticated
  using ((select auth.uid()) = id);

create policy "Customers can update their own profile"
  on public.profiles for update to authenticated
  using ((select auth.uid()) = id and role = 'customer')
  with check ((select auth.uid()) = id and role = 'customer');

create policy "Public can read approved providers"
  on public.providers for select to anon, authenticated
  using (status = 'approved');

create policy "Provider can read their own provider record"
  on public.providers for select to authenticated
  using (user_id = (select auth.uid()));

create policy "Public can read categories"
  on public.categories for select to anon, authenticated
  using (true);

create policy "Public can read active services from approved providers"
  on public.services for select to anon, authenticated
  using (
    status = 'active'
    and exists (
      select 1
      from public.providers
      where providers.id = services.provider_id
        and providers.status = 'approved'
    )
  );

create policy "Customer can read their own orders"
  on public.orders for select to authenticated
  using (
    customer_id = (select auth.uid())
    or exists (
      select 1
      from public.providers
      where providers.id = orders.provider_id
        and providers.user_id = (select auth.uid())
    )
  );

create policy "Customer can create an order at the listed service price"
  on public.orders for insert to authenticated
  with check (
    customer_id = (select auth.uid())
    and status = 'waiting_provider'
    and exists (
      select 1
      from public.profiles
      where profiles.id = (select auth.uid())
        and profiles.role = 'customer'
    )
    and exists (
      select 1
      from public.services
      join public.providers on providers.id = services.provider_id
      where services.id = orders.service_id
        and services.provider_id = orders.provider_id
        and services.status = 'active'
        and providers.status = 'approved'
        and services.base_price = orders.total
    )
  );

create or replace function public.search_public_services(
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
    count(*) over ()
  from public.services
  join public.providers on providers.id = services.provider_id
  left join public.categories on categories.id = services.category_id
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

create or replace function public.snapshot_customer_order_details()
returns trigger
language plpgsql
security definer
set search_path = ''
as $$
begin
  select
    services.title,
    coalesce(nullif(providers.business_name, ''), providers.display_name),
    providers.location,
    categories.name
  into
    new.service_title,
    new.provider_name,
    new.provider_location,
    new.category_name
  from public.services
  join public.providers on providers.id = services.provider_id
  left join public.categories on categories.id = services.category_id
  where services.id = new.service_id;

  if new.service_title is null then
    raise exception 'Service details could not be captured for this order.';
  end if;

  return new;
end;
$$;

revoke all on function public.snapshot_customer_order_details() from public, anon, authenticated;

create trigger snapshot_customer_order_details_before_insert
  before insert on public.orders
  for each row execute function public.snapshot_customer_order_details();

create or replace function public.create_customer_profile()
returns trigger
language plpgsql
security definer
set search_path = ''
as $$
begin
  insert into public.profiles (id, full_name, role)
  values (
    new.id,
    coalesce(new.raw_user_meta_data ->> 'full_name', ''),
    'customer'
  );
  return new;
end;
$$;

revoke all on function public.create_customer_profile() from public, anon, authenticated;

create trigger on_auth_user_created_create_customer_profile
  after insert on auth.users
  for each row execute function public.create_customer_profile();

insert into public.categories (name, slug, description)
values
  ('Rumah & Bangunan', 'rumah-bangunan', 'Perbaikan, renovasi, dan perawatan rumah'),
  ('Kebersihan', 'kebersihan', 'Layanan kebersihan rumah dan area kerja'),
  ('Teknologi', 'teknologi', 'Komputer, jaringan, dan kebutuhan digital'),
  ('Kendaraan', 'kendaraan', 'Servis dan perawatan kendaraan'),
  ('Acara & Hiburan', 'acara-hiburan', 'Kebutuhan acara dan hiburan'),
  ('Kecantikan & Perawatan Diri', 'kecantikan-perawatan-diri', 'Layanan perawatan rambut, rias, dan kecantikan'),
  ('Kesehatan & Kebugaran', 'kesehatan-kebugaran', 'Layanan kebugaran dan pendampingan kesehatan non-medis'),
  ('Pendidikan & Kursus', 'pendidikan-kursus', 'Les privat, pelatihan, dan kursus keterampilan'),
  ('Makanan & Katering', 'makanan-katering', 'Jasa memasak, penyediaan makanan, dan katering'),
  ('Pindahan & Logistik', 'pindahan-logistik', 'Jasa pindahan, pengangkutan, dan pengiriman barang')
on conflict (slug) do update
set name = excluded.name,
    description = excluded.description;
