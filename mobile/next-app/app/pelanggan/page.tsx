import { connection } from "next/server";

import { CustomerDashboard } from "@/components/customer-dashboard";
import { CustomerGate } from "@/components/customer-gate";
import { PageFrame } from "@/components/page-frame";
import { getCatalog } from "@/lib/data/catalog";
import { getCustomerContext, getCustomerOrders } from "@/lib/data/customer";
import { getPublicReviews } from "@/lib/data/reviews";
import { previewCategories } from "@/lib/constants/categories";

export const instant = false;

export default async function CustomerDashboardPage() {
  await connection();
  const customer = await getCustomerContext();

  if (
    customer.status !== "ready" &&
    customer.status !== "unconfigured"
  ) {
    return (
      <PageFrame
        role="customer"
        pageClass="customer-home-page"
        active="Dashboard"
      >
        <section className="section-heading">
          <span className="eyebrow">AREA PELANGGAN</span>
          <h1>Akun Jasa Kita</h1>
        </section>
        <CustomerGate status={customer.status} />
      </PageFrame>
    );
  }

  const preview = customer.status === "unconfigured";
  const orders =
    customer.status === "ready"
      ? await getCustomerOrders(customer.client, customer.user.id)
      : [];
  const [catalog, reviews] = await Promise.all([
    getCatalog("", ""),
    getPublicReviews(3),
  ]);
  const categories =
    catalog.status === "ready" ? catalog.categories : previewCategories;
  const services = catalog.status === "ready" ? catalog.services : [];
  const customerName =
    customer.status === "ready"
      ? customer.profile.full_name || "Pelanggan"
      : "Pelanggan";

  return (
    <PageFrame
      role="customer"
      pageClass="customer-home-page"
      active="Dashboard"
    >
      {catalog.status === "error" ? (
        <div className="notice" role="alert">
          Katalog tidak dapat dimuat. Periksa koneksi database, lalu coba
          kembali.
        </div>
      ) : null}
      {orders === null ? (
        <div className="notice" role="alert">
          Ringkasan pesanan tidak dapat dimuat. Coba muat ulang halaman.
        </div>
      ) : null}

      <CustomerDashboard
        customerName={customerName}
        orders={orders}
        categories={categories}
        services={services}
        reviews={reviews.reviews}
        catalogStatus={catalog.status}
        preview={preview}
      />
    </PageFrame>
  );
}
