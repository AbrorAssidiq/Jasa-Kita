import Link from "next/link";

import { RatingStars } from "@/components/rating-stars";
import { TopProviderList } from "@/components/top-provider-list";
import type {
  CatalogCategory,
  CatalogResult,
  CatalogService,
} from "@/lib/data/catalog";
import type { CustomerOrder } from "@/lib/data/customer";
import type { PublicReview } from "@/lib/data/reviews";

type CustomerDashboardProps = {
  customerName: string;
  orders: CustomerOrder[] | null;
  categories: CatalogCategory[];
  services: CatalogService[];
  reviews: PublicReview[];
  catalogStatus: CatalogResult["status"];
  preview: boolean;
};

const priceFormatter = new Intl.NumberFormat("id-ID");

const dayFormatter = new Intl.DateTimeFormat("id-ID", {
  weekday: "long",
  day: "numeric",
  month: "long",
  year: "numeric",
  timeZone: "Asia/Jakarta",
});

const shortDateFormatter = new Intl.DateTimeFormat("id-ID", {
  day: "numeric",
  month: "short",
  timeZone: "Asia/Jakarta",
});

const orderStatusLabels: Record<CustomerOrder["status"], string> = {
  waiting_provider: "Menunggu provider",
  accepted: "Diterima",
  in_progress: "Sedang dikerjakan",
  completed: "Selesai",
  cancelled: "Dibatalkan",
};

const activeStatusLabels: Record<
  "waiting_provider" | "accepted" | "in_progress",
  string
> = {
  waiting_provider: "Menunggu konfirmasi",
  accepted: "Diterima penyedia",
  in_progress: "Sedang dikerjakan",
};

const activeSteps = ["Diajukan", "Diterima", "Dikerjakan"] as const;

const categoryHrefs: Record<string, string> = {
  "rumah-bangunan": "/kategori/rumah-bangunan",
};

const categoryPaths: Record<string, string> = {
  "rumah-bangunan":
    "m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z",
  kebersihan: "m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z",
  teknologi: "M4 5h16v12H4z M8 21h8 M12 17v4",
  kendaraan:
    "M5 11l2-5h10l2 5 2 2v5h-3v-2H6v2H3v-5z M5 11h14 M7.5 15h.01 M16.5 15h.01",
  "acara-hiburan": "M12 3v18 M3 12h18 M5.6 5.6l12.8 12.8 M18.4 5.6 5.6 18.4",
  "kecantikan-perawatan-diri":
    "M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M8 14s1.5 2 4 2 4-2 4-2 M9 9h.01 M15 9h.01",
  "kesehatan-kebugaran":
    "M20.8 8.6c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10A4.6 4.6 0 0 1 12 6.1a4.6 4.6 0 0 1 8.8 2.5z",
  "pendidikan-kursus":
    "M3 5.5A2.5 2.5 0 0 1 5.5 3H12v18H5.5A2.5 2.5 0 0 0 3 23z M21 5.5A2.5 2.5 0 0 0 18.5 3H12v18h6.5a2.5 2.5 0 0 1 2.5 2z",
  "makanan-katering": "M4 11h16l-2 9H6z M7 7V4 M12 7V3 M17 7V4",
  "pindahan-logistik":
    "M3 7h11v11H3z M14 11h4l3 3v4h-7z M7 19a2 2 0 1 0 0 .01 M18 19a2 2 0 1 0 0 .01",
};

const categoryShortNames: Record<string, string> = {
  "rumah-bangunan": "Rumah & Bangunan",
  kebersihan: "Kebersihan",
  teknologi: "Teknologi",
  kendaraan: "Kendaraan",
  "acara-hiburan": "Acara & Hiburan",
  "kecantikan-perawatan-diri": "Kecantikan & Perawatan",
  "kesehatan-kebugaran": "Kesehatan & Kebugaran",
  "pendidikan-kursus": "Pendidikan & Kursus",
  "makanan-katering": "Makanan & Katering",
  "pindahan-logistik": "Pindahan & Logistik",
};

const quickSearches = [
  { label: "Servis AC", query: "servis AC" },
  { label: "Bersih rumah", query: "bersih rumah" },
  { label: "Pindahan", query: "pindahan" },
];

const fallbackCategoryPath =
  "M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M16 8l-2.5 5.5L8 16l2.5-5.5z";

function formatPrice(value: number) {
  return `Rp ${priceFormatter.format(value)}`;
}

function firstNameOf(name: string) {
  return name.trim().split(/\s+/)[0] || "Pelanggan";
}

function greetingFor(date: Date) {
  const hourPart = new Intl.DateTimeFormat("en-GB", {
    hour: "2-digit",
    hour12: false,
    timeZone: "Asia/Jakarta",
  })
    .formatToParts(date)
    .find((part) => part.type === "hour")?.value;
  const hour = Number(hourPart ?? 9) % 24;

  if (hour < 11) return "Selamat pagi";
  if (hour < 15) return "Selamat siang";
  if (hour < 18) return "Selamat sore";
  return "Selamat malam";
}

function isActiveStatus(
  status: CustomerOrder["status"],
): status is keyof typeof activeStatusLabels {
  return (
    status === "waiting_provider" ||
    status === "accepted" ||
    status === "in_progress"
  );
}

function activeStepIndex(status: CustomerOrder["status"]) {
  if (status === "accepted") return 1;
  if (status === "in_progress") return 2;
  return 0;
}

function ChevronIcon() {
  return (
    <svg viewBox="0 0 24 24" aria-hidden="true">
      <path d="m9 6 6 6-6 6" />
    </svg>
  );
}

export function CustomerDashboard({
  customerName,
  orders,
  categories,
  services,
  reviews,
  catalogStatus,
  preview,
}: CustomerDashboardProps) {
  const orderList = orders ?? [];
  const firstName = firstNameOf(customerName);
  const now = new Date();
  const activeOrder = orderList.find((order) => isActiveStatus(order.status));
  const activeOrderCount = orderList.filter((order) =>
    isActiveStatus(order.status),
  ).length;
  const completedOrderCount = orderList.filter(
    (order) => order.status === "completed",
  ).length;
  const activeStep = activeOrder ? activeStepIndex(activeOrder.status) : 0;
  const showStats = !preview && orderList.length > 0;

  return (
    <div className="cd">
      <header className="cd-intro">
        <p className="cd-date">{dayFormatter.format(now)}</p>
        <h1>
          {greetingFor(now)}, {firstName}
        </h1>
        <p className="cd-lede">
          {preview
            ? "Tampilan pratinjau. Data akun dan pesanan belum terhubung."
            : "Cek pesanan yang sedang berjalan atau cari layanan untuk kebutuhan Anda."}
        </p>

        <form className="cd-search" action="/layanan" role="search">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
          </svg>
          <input
            type="search"
            name="q"
            maxLength={100}
            placeholder="Cari layanan, misalnya servis AC"
            aria-label="Cari layanan jasa"
          />
          <button type="submit">Cari</button>
        </form>

        <nav className="cd-quick" aria-label="Pencarian populer">
          <span>Sering dicari</span>
          {quickSearches.map((item) => (
            <Link
              href={`/layanan?q=${encodeURIComponent(item.query)}`}
              key={item.query}
            >
              {item.label}
            </Link>
          ))}
        </nav>
      </header>

      {preview ? (
        <section className="cd-empty" aria-labelledby="cd-preview-title">
          <span className="cd-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M12 3 4.5 6.2v5.4c0 4.4 3.1 8 7.5 9.4 4.4-1.4 7.5-5 7.5-9.4V6.2z" />
              <path d="m9.2 12 2 2 3.6-3.8" />
            </svg>
          </span>
          <div>
            <h2 id="cd-preview-title">Dashboard masih pratinjau</h2>
            <p>
              Hubungkan Supabase agar pesanan dan data akun tampil di sini.
            </p>
            <Link className="cd-btn" href="/masuk">
              Masuk
            </Link>
          </div>
        </section>
      ) : activeOrder && isActiveStatus(activeOrder.status) ? (
        <section className="cd-active" aria-labelledby="cd-active-title">
          <div className="cd-active-head">
            <span className="cd-active-kicker">
              <span className="cd-live-dot" aria-hidden="true" />
              Pesanan berjalan
            </span>
            <span className="cd-active-state">
              {activeStatusLabels[activeOrder.status]}
            </span>
          </div>
          <h2 id="cd-active-title">{activeOrder.service_title}</h2>
          <p className="cd-active-provider">
            <span className="cd-active-avatar" aria-hidden="true">
              {activeOrder.provider_name.slice(0, 1).toUpperCase()}
            </span>
            <span>
              {activeOrder.provider_name}
              {activeOrder.provider_location
                ? ` · ${activeOrder.provider_location}`
                : ""}
            </span>
          </p>
          <ol className="cd-steps" aria-label="Tahap pesanan">
            {activeSteps.map((label, index) => {
              const state =
                index < activeStep
                  ? "done"
                  : index === activeStep
                    ? "current"
                    : "upcoming";
              return (
                <li className={`cd-step cd-step-${state}`} key={label}>
                  <span className="cd-step-dot" aria-hidden="true">
                    {state === "done" ? (
                      <svg viewBox="0 0 24 24">
                        <path d="m5 12.5 4.5 4.5L19 7.5" />
                      </svg>
                    ) : (
                      index + 1
                    )}
                  </span>
                  <span className="cd-step-label">{label}</span>
                </li>
              );
            })}
          </ol>
          <div className="cd-active-foot">
            <span className="cd-active-total">
              <small>Total</small>
              {formatPrice(activeOrder.total)}
            </span>
            <Link className="cd-active-link" href="/pelanggan/pesanan">
              Lihat detail
              <ChevronIcon />
            </Link>
          </div>
        </section>
      ) : (
        <section className="cd-empty" aria-labelledby="cd-empty-title">
          <span className="cd-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <path d="M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z" />
              <path d="M9 8h6M9 12h4" />
            </svg>
          </span>
          <div>
            <h2 id="cd-empty-title">Belum ada pesanan berjalan</h2>
            <p>
              Pilih layanan, lalu pesan penyedia yang cocok. Status pesanan
              akan muncul di sini.
            </p>
            <Link className="cd-btn" href="/layanan">
              Cari layanan
            </Link>
          </div>
        </section>
      )}

      {showStats ? (
        <dl className="cd-stats" aria-label="Ringkasan pesanan">
          <div>
            <dt>Total</dt>
            <dd>{orderList.length}</dd>
          </div>
          <div>
            <dt>Berjalan</dt>
            <dd>{activeOrderCount}</dd>
          </div>
          <div>
            <dt>Selesai</dt>
            <dd>{completedOrderCount}</dd>
          </div>
        </dl>
      ) : null}

      <section className="cd-section" aria-labelledby="cd-categories-title">
        <header className="cd-section-head">
          <div>
            <span className="cd-eyebrow">Kategori</span>
            <h2 id="cd-categories-title">Pilih layanan</h2>
          </div>
          <Link className="cd-more" href="/layanan">
            Semua layanan
            <ChevronIcon />
          </Link>
        </header>
        <div className="cd-categories">
          {categories.map((category) => (
            <Link
              className="cd-category"
              href={
                categoryHrefs[category.slug] ??
                `/layanan?category=${encodeURIComponent(category.slug)}`
              }
              aria-label={`Kategori ${category.name}`}
              key={category.id}
            >
              <span className="cd-category-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                  <path
                    d={categoryPaths[category.slug] ?? fallbackCategoryPath}
                  />
                </svg>
              </span>
              <span className="cd-category-label">
                {categoryShortNames[category.slug] ?? category.name}
              </span>
            </Link>
          ))}
        </div>
      </section>

      {orderList.length > 0 ? (
        <section className="cd-section" aria-labelledby="cd-orders-title">
          <header className="cd-section-head">
            <div>
              <span className="cd-eyebrow">Riwayat</span>
              <h2 id="cd-orders-title">Pesanan terakhir</h2>
            </div>
            <Link className="cd-more" href="/pelanggan/pesanan">
              Semua pesanan
              <ChevronIcon />
            </Link>
          </header>
          <div className="cd-orders">
            {orderList.slice(0, 3).map((order) => (
              <Link
                className="cd-order"
                href="/pelanggan/pesanan"
                key={order.id}
              >
                <span className="cd-order-avatar" aria-hidden="true">
                  {order.provider_name.slice(0, 1).toUpperCase()}
                </span>
                <span className="cd-order-body">
                  <span className="cd-order-top">
                    <span className="cd-order-title">{order.service_title}</span>
                    <span className="cd-order-total">
                      {formatPrice(order.total)}
                    </span>
                  </span>
                  <span className="cd-order-provider">
                    {order.provider_name}
                    {order.category_name ? ` · ${order.category_name}` : ""}
                  </span>
                  <span className="cd-order-foot">
                    <span
                      className={`cd-status cd-status-${order.status}`}
                    >
                      <i aria-hidden="true" />
                      {orderStatusLabels[order.status]}
                    </span>
                    <time
                      dateTime={order.created_at}
                      suppressHydrationWarning
                    >
                      {shortDateFormatter.format(new Date(order.created_at))}
                    </time>
                  </span>
                </span>
              </Link>
            ))}
          </div>
        </section>
      ) : null}

      <section className="cd-section" aria-labelledby="cd-providers-title">
        <header className="cd-section-head">
          <div>
            <span className="cd-eyebrow">Rekomendasi</span>
            <h2 id="cd-providers-title">Penyedia pilihan</h2>
          </div>
          <Link className="cd-more" href="/layanan">
            Lihat semua
            <ChevronIcon />
          </Link>
        </header>
        <div className="cd-providers">
          <TopProviderList
            services={services}
            unavailable={catalogStatus !== "ready"}
            preview={catalogStatus === "unconfigured"}
            limit={3}
          />
        </div>
      </section>

      {reviews.length > 0 ? (
        <section className="cd-section" aria-labelledby="cd-reviews-title">
          <header className="cd-section-head">
            <div>
              <span className="cd-eyebrow">Ulasan</span>
              <h2 id="cd-reviews-title">Dari pelanggan lain</h2>
            </div>
          </header>
          <div className="cd-reviews">
            {reviews.slice(0, 2).map((review) => (
              <article className="cd-review" key={review.id}>
                <RatingStars rating={review.rating} />
                <p className="cd-review-quote">“{review.comment}”</p>
                <footer className="cd-review-meta">
                  <span className="cd-review-avatar" aria-hidden="true">
                    {review.reviewer_name.slice(0, 1).toUpperCase()}
                  </span>
                  <span className="cd-review-who">
                    <strong>{review.reviewer_name}</strong>
                    <small>
                      Pelanggan · {review.provider_name}
                    </small>
                  </span>
                </footer>
              </article>
            ))}
          </div>
        </section>
      ) : null}
    </div>
  );
}
