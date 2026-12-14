import Link from "next/link";

import type { CatalogService } from "@/lib/data/catalog";

export function ServiceCard({ service }: { service: CatalogService }) {
  const providerName =
    service.provider.business_name || service.provider.display_name;

  return (
    <article className="service-list-card">
      <div className="service-card-topline">
        <span className="service-category">
          {service.category?.name ?? "Layanan jasa"}
        </span>
        <span className="service-provider-location">
          {service.provider.location || "Lokasi belum ditentukan"}
        </span>
      </div>
      <h2>{service.title}</h2>
      <p className="service-provider-name">{providerName}</p>
      {service.description ? (
        <p className="service-description">{service.description}</p>
      ) : null}
      <div className="service-card-bottom">
        <strong>
          Mulai Rp {new Intl.NumberFormat("id-ID").format(service.base_price)}
        </strong>
        <Link className="text-link" href={`/layanan/${service.id}`}>
          Lihat detail <span aria-hidden="true">→</span>
        </Link>
      </div>
    </article>
  );
}
