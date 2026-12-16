import Link from "next/link";

import { RatingStars } from "@/components/rating-stars";
import { previewTopProviders } from "@/lib/constants/preview-home";
import type { PreviewProvider } from "@/lib/constants/preview-home";
import type { CatalogService } from "@/lib/data/catalog";

type ProviderSummary = {
  id: string;
  name: string;
  category: string;
  location: string | null;
  price: number;
  rating: number | null;
  reviewCount: number;
  serviceCount: number;
  serviceTitle: string;
  href: string;
  preview?: boolean;
};

const priceFormatter = new Intl.NumberFormat("id-ID");

function summarizeProviders(services: CatalogService[]): ProviderSummary[] {
  const providers = new Map<string, ProviderSummary>();

  for (const service of services) {
    const providerName =
      service.provider.business_name || service.provider.display_name;
    const existing = providers.get(service.provider.id);

    if (!existing) {
      providers.set(service.provider.id, {
        id: service.provider.id,
        name: providerName,
        category: service.category?.name ?? "Layanan jasa",
        location: service.provider.location,
        price: service.base_price,
        rating: service.rating_average,
        reviewCount: service.review_count,
        serviceCount: 1,
        serviceTitle: service.title,
        href: `/layanan/${service.id}`,
      });
      continue;
    }

    existing.serviceCount += 1;
    existing.reviewCount = Math.max(
      existing.reviewCount,
      service.review_count,
    );
    if (
      service.rating_average !== null &&
      (existing.rating === null || service.rating_average > existing.rating)
    ) {
      existing.rating = service.rating_average;
    }
    if (service.base_price < existing.price) {
      existing.price = service.base_price;
      existing.serviceTitle = service.title;
      existing.href = `/layanan/${service.id}`;
    }
  }

  return [...providers.values()].sort(
    (a, b) =>
      (b.rating ?? -1) - (a.rating ?? -1) ||
      b.reviewCount - a.reviewCount ||
      b.serviceCount - a.serviceCount ||
      a.name.localeCompare(b.name, "id"),
  );
}

function previewSummaries(providers: PreviewProvider[]): ProviderSummary[] {
  return providers.map((provider) => ({
    id: provider.id,
    name: provider.name,
    category: provider.category,
    location: provider.location,
    price: provider.price,
    rating: provider.rating,
    reviewCount: provider.reviewCount,
    serviceCount: 1,
    serviceTitle: provider.service,
    href: `/layanan?q=${encodeURIComponent(provider.service)}`,
    preview: true,
  }));
}

export function TopProviderList({
  services,
  unavailable = false,
  preview = false,
  previewProviders = previewTopProviders,
  limit = 4,
  emptyTitle,
  emptyDescription,
}: {
  services: CatalogService[];
  unavailable?: boolean;
  preview?: boolean;
  previewProviders?: PreviewProvider[];
  limit?: number;
  emptyTitle?: string;
  emptyDescription?: string;
}) {
  const providers =
    services.length > 0
      ? summarizeProviders(services)
      : preview
        ? previewSummaries(previewProviders)
        : [];

  if (providers.length === 0) {
    return (
      <div className="home-provider-empty">
        <span className="home-provider-empty-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
          </svg>
        </span>
        <div>
          <strong>
            {emptyTitle ??
              (unavailable
                ? "Katalog belum terhubung"
                : "Rekomendasi segera hadir")}
          </strong>
          <p>
            {emptyDescription ??
              (unavailable
                ? "Data penyedia dari database akan tampil setelah katalog dihubungkan."
                : "Penyedia jasa akan tampil di sini setelah tersedia.")}
          </p>
        </div>
      </div>
    );
  }

  return (
    <>
      {preview ? (
        <p className="home-preview-note">
          Contoh tampilan. Data penyedia asli akan muncul setelah database
          terhubung.
        </p>
      ) : null}
      <div className="home-provider-list">
        {providers.slice(0, limit).map((provider) => (
          <article
            className="home-provider-card home-provider-card-top"
            key={provider.id}
          >
            <span className="home-provider-avatar" aria-hidden="true">
              {provider.name.slice(0, 1).toUpperCase()}
            </span>
            <div className="home-provider-info">
              <div className="home-provider-heading">
                <h3>{provider.name}</h3>
                {provider.preview ? (
                  <span className="home-provider-demo">Contoh</span>
                ) : (
                  <span className="home-provider-verified">Terverifikasi</span>
                )}
              </div>
              <div className="home-provider-rating-row">
                <RatingStars
                  rating={provider.rating}
                  reviewCount={provider.reviewCount}
                />
              </div>
              <span className="home-provider-category">
                {provider.category}
              </span>
              <p className="home-provider-service">{provider.serviceTitle}</p>
              <span className="home-provider-location">
                <svg
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  strokeWidth="1.8"
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  aria-hidden="true"
                >
                  <path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11z" />
                  <circle cx="12" cy="10" r="2.5" />
                </svg>
                {provider.location || "Lokasi belum dicantumkan"}
                {provider.serviceCount > 1 ? (
                  <span className="home-provider-service-count">
                    · {provider.serviceCount} layanan
                  </span>
                ) : null}
              </span>
              <div className="home-provider-footer">
                <span className="home-provider-price">
                  Rp {priceFormatter.format(provider.price)}{" "}
                  <small>/ mulai</small>
                </span>
                <Link className="home-provider-cta" href={provider.href}>
                  Lihat layanan
                </Link>
              </div>
            </div>
          </article>
        ))}
      </div>
    </>
  );
}
