import Link from "next/link";
import { connection } from "next/server";

import { PageFrame } from "@/components/page-frame";
import { getService } from "@/lib/data/catalog";
import { getCustomerContext } from "@/lib/data/customer";

export const instant = false;

type ServicePageProps = {
  params: Promise<{ id: string }>;
};

export default async function ServicePage({ params }: ServicePageProps) {
  await connection();
  const [{ id }, customer] = await Promise.all([
    params,
    getCustomerContext(),
  ]);
  const result = await getService(id);
  const role = customer.status === "ready" ? "customer" : "guest";

  if (result.status !== "ready") {
    const unavailable = result.status === "unconfigured";

    return (
      <PageFrame
        role={role}
        pageClass="guest-categories-page"
        active="Kategori"
      >
        <section className="section-heading">
          <span className="eyebrow">DETAIL LAYANAN</span>
          <h1>
            {unavailable
              ? "Detail layanan akan tersedia"
              : result.status === "not_found"
                ? "Layanan tidak ditemukan"
                : "Detail layanan tidak dapat dimuat"}
          </h1>
          <p>
            {unavailable
              ? "Informasi layanan akan tampil setelah katalog terhubung ke database."
              : result.status === "not_found"
                ? "Layanan mungkin sudah tidak aktif atau alamatnya tidak valid."
                : "Periksa koneksi database, lalu coba kembali."}
          </p>
        </section>
        <div className="service-empty-state">
          <Link className="btn btn-primary" href="/layanan">
            Kembali ke katalog
          </Link>
        </div>
      </PageFrame>
    );
  }

  const { service } = result;
  const providerName =
    service.provider.business_name || service.provider.display_name;

  return (
    <PageFrame
      role={role}
      pageClass="guest-categories-page"
      active="Kategori"
    >
      <Link className="back-link" href="/layanan">
        ← Kembali ke katalog
      </Link>
      <article className="service-result-card service-detail-card">
        <span className="service-result-avatar" aria-hidden="true">
          {providerName.slice(0, 1).toUpperCase()}
        </span>
        <div className="service-result-content">
          <span className="service-result-provider">
            {service.category?.name ?? "Layanan jasa"}
          </span>
          <h1>{service.title}</h1>
          <h2 className="service-result-provider">{providerName}</h2>
          <p className="service-result-description">
            {service.description || "Penyedia belum menambahkan deskripsi."}
          </p>
          <div className="service-result-meta">
            <span>
              📍 {service.provider.location || "Lokasi belum ditentukan"}
            </span>
            <strong>
              Mulai Rp{" "}
              {new Intl.NumberFormat("id-ID").format(service.base_price)}
            </strong>
          </div>
          <Link className="guest-service-action" href={`/pesan/${service.id}`}>
            Pesan layanan
          </Link>
        </div>
      </article>
    </PageFrame>
  );
}
