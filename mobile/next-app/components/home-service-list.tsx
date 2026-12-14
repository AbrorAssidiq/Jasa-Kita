import Link from "next/link";
import type { CatalogService } from "@/lib/data/catalog";

export function HomeServiceList({
  services,
  unavailable = false,
}: {
  services: CatalogService[];
  unavailable?: boolean;
}) {
  if (services.length === 0) {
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
            {unavailable ? "Katalog belum terhubung" : "Rekomendasi segera hadir"}
          </strong>
          <p>
            {unavailable
              ? "Data layanan dari penyedia akan tampil setelah database dihubungkan."
              : "Penyedia jasa akan tampil di sini setelah tersedia."}
          </p>
        </div>
      </div>
    );
  }

  return (
    <div className="home-provider-list">
      {services.slice(0, 3).map((service) => {
        const providerName =
          service.provider.business_name || service.provider.display_name;

        return (
          <article className="home-provider-card" key={service.id}>
            <span className="home-provider-avatar" aria-hidden="true">
              {service.category?.name.slice(0, 1) ?? "J"}
            </span>
            <div className="home-provider-info">
              <div className="home-provider-heading">
                <h3>{providerName}</h3>
                <span className="home-provider-verified">Terverifikasi</span>
              </div>
              <span className="home-provider-category">
                {service.category?.name ?? "Layanan jasa"}
              </span>
              <p className="home-provider-service">{service.title}</p>
              <span className="home-provider-location">
                {service.provider.location || "Lokasi belum dicantumkan"}
              </span>
              <div className="home-provider-footer">
                <span className="home-provider-price">
                  Rp {new Intl.NumberFormat("id-ID").format(service.base_price)}{" "}
                  <small>/ mulai</small>
                </span>
                <Link
                  className="home-provider-cta"
                  href={`/layanan/${service.id}`}
                >
                  Lihat layanan
                </Link>
              </div>
            </div>
          </article>
        );
      })}
    </div>
  );
}
