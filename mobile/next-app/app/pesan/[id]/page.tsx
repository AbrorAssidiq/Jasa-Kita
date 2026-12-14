import Link from "next/link";
import { connection } from "next/server";

import { CustomerGate } from "@/components/customer-gate";
import { OrderForm } from "@/components/order-form";
import { PageFrame } from "@/components/page-frame";
import { getService } from "@/lib/data/catalog";
import { getCustomerContext } from "@/lib/data/customer";

export const instant = false;

type NewOrderPageProps = {
  params: Promise<{ id: string }>;
};

export default async function NewOrderPage({ params }: NewOrderPageProps) {
  await connection();
  const [{ id }, customer] = await Promise.all([
    params,
    getCustomerContext(),
  ]);
  const serviceResult = await getService(id);
  const role = customer.status === "ready" ? "customer" : "guest";
  const pageClass = role === "customer" ? "service-search-page" : "guest-categories-page";

  if (serviceResult.status === "unconfigured") {
    return (
      <PageFrame role={role} pageClass={pageClass} active="Kategori">
        <section className="section-heading">
          <span className="eyebrow">PERMINTAAN LAYANAN</span>
          <h1>Pemesanan belum tersedia</h1>
          <p>
            Formulir pemesanan akan aktif setelah katalog dan database
            dihubungkan.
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
  if (serviceResult.status !== "ready") {
    return (
      <PageFrame role={role} pageClass={pageClass} active="Kategori">
        <section className="section-heading">
          <span className="eyebrow">PERMINTAAN LAYANAN</span>
          <h1>
            {serviceResult.status === "not_found"
              ? "Layanan tidak tersedia"
              : "Informasi layanan tidak dapat dimuat"}
          </h1>
          <p>
            {serviceResult.status === "not_found"
              ? "Pilih layanan lain dari katalog."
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

  if (customer.status !== "ready") {
    return (
      <PageFrame role="guest" pageClass="guest-categories-page" active="Kategori">
        <section className="section-heading">
          <span className="eyebrow">PERMINTAAN LAYANAN</span>
          <h1>Masuk sebelum membuat pesanan</h1>
          <p>Permintaan layanan akan tersimpan pada akun pelanggan Anda.</p>
        </section>
        {customer.status === "unauthenticated" ? (
          <div className="service-empty-state">
            <p>Masuk sebagai pelanggan untuk menyimpan permintaan ini.</p>
            <Link
              className="btn btn-primary"
              href={`/masuk?next=${encodeURIComponent(`/pesan/${id}`)}`}
            >
              Masuk untuk melanjutkan
            </Link>
          </div>
        ) : (
          <CustomerGate status={customer.status} />
        )}
      </PageFrame>
    );
  }

  const { service } = serviceResult;

  return (
    <PageFrame role="customer" pageClass="service-search-page" active="Kategori">
      <Link className="back-link" href={`/layanan/${service.id}`}>
        ← Kembali ke detail layanan
      </Link>
      <section className="section-heading">
        <span className="eyebrow">PERMINTAAN LAYANAN</span>
        <h1>{service.title}</h1>
        <p>
          Penyedia:{" "}
          {service.provider.business_name || service.provider.display_name}
        </p>
      </section>
      <section className="profile-card">
        <OrderForm serviceId={service.id} price={service.base_price} />
      </section>
    </PageFrame>
  );
}
