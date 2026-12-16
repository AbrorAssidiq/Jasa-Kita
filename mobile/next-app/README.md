# Jasa Kita Web

Next.js application for the gradual Jasa Kita migration. The existing PHP app
remains in `mobile/` and is not modified by this migration.

## Requirements

- Node.js 20.9 or newer
- npm
- A Supabase project for live catalog, account, and order data

## Run locally

From `mobile/next-app`:

```powershell
npm ci
npm run dev
```

Open `http://localhost:3000`.

Preview routes:

- Guest and customer: `/`, `/layanan`, `/pelanggan`.
- Rumah & Bangunan provider directory: `/kategori/rumah-bangunan`.
- Provider: `/provider` (sign-in preview: `/provider/masuk`).
- Admin: `/admin` (sign-in preview: `/admin/masuk`).

## Guest, customer, Provider, and Admin previews

The Next.js app now includes:

- Public catalog with category and keyword filters, and service details.
- Homepage with hero search, featured providers and ratings, a three-step
  guide, customer testimonials, and a provider call to action.
- Customer registration and sign-in using Supabase Auth.
- Customer dashboard, profile editing, order requests, and order history.
- Provider dashboard and the PHP Provider page set, including orders, services,
  profile, verification, schedule, income, reviews, and notifications.
- Admin dashboard and the PHP Admin page set, including orders, users, providers,
  services, transactions, refunds, reports, and settings.
- PostgreSQL schema and Row Level Security policies in
  `supabase/migrations/202606120001_guest_customer.sql` and
  `supabase/migrations/202606120002_reviews_and_ratings.sql`.

No sample provider, service, or customer data is presented as live data. The
catalog will show an empty state until approved providers and active services
exist in Supabase. When Supabase is not configured, the homepage shows
provider and testimonial samples that are labelled "Contoh" so the layout can
be reviewed without being mistaken for live data. Guest and customer screens reuse the PHP app's visual
system; Provider and Admin screens reuse their PHP visual styles. Until those
workflows are connected to a backend, their lists and metrics remain empty and
their write actions are disabled. Customer auth forms also remain disabled
until Supabase is configured. Provider and Admin sign-in routes are previews
only and do not authenticate users.

## Connect Supabase

1. Create a Supabase project and open its SQL Editor.
2. Run the SQL in
   `supabase/migrations/202606120001_guest_customer.sql`, then
   `supabase/migrations/202606120002_reviews_and_ratings.sql`.
3. Copy `.env.example` to `.env.local`.
4. Set `NEXT_PUBLIC_SUPABASE_URL` and `NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY`
   using the project URL and publishable key from Supabase. A legacy anon key
   can be used as the publishable key if that is what the project exposes.
5. Restart `npm run dev`.

Do not use or expose the Supabase service-role key in this application. The
publishable key is intended for client-facing projects; access is restricted
by the database policies in the migration. Configure email confirmation and
the allowed redirect URLs in Supabase Auth before testing account creation.

The migration seeds the same ten service categories used in the PHP schema.
Provider and service records are intentionally not seeded: only real providers
approved by the Admin should appear in the public catalog. Provider and Admin
pages currently provide UI previews; their data and management actions are not
connected to Supabase.

## Deployment

For Vercel, import the repository and set the same two public Supabase
environment variables in the project settings. Configure the production and
preview redirect URLs in Supabase Auth. Keep `.env.local` out of Git.

Keep the PHP application available for comparison until the migrated flows
have been connected, tested against Supabase, and approved.
