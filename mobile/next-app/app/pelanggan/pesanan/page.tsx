import Link from "next/link";
import { connection } from "next/server";

import { CustomerGate } from "@/components/customer-gate";
import { OrderList } from "@/components/order-list";
import { PageFrame } from "@/components/page-frame";
import { getCustomerContext, getCustomerOrders } from "@/lib/data/customer";

export const instant = false;

type OrdersPageProps = {
  searchParams: Promise<{ baru?: string }>;
};

export default async function CustomerOrdersPage({
  searchParams,
}: OrdersPageProps) {
  await connection();
  const customer = await getCustomerContext();

  if (
    customer.status !== "ready" &&
    customer.status !== "unconfigured"
  ) {
    return (
      <PageFrame
        role="customer"
        pageClass="customer-orders-page"
        active="Pesanan"
      >
        <section className="section-heading">
          <span className="eyebrow">CUSTOMER · JASA KITA</span>
          <h1>Pesanan saya</h1>
          <p>Pantau status dan riwayat layanan yang pernah Anda pesan.</p>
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
  const params = await searchParams;
  const newOrderIsVisible =
    !preview &&
    typeof params.baru === "string" &&
    orders?.some((order) => order.id === params.baru);
  const activeOrders =
    orders?.filter(
      (order) =>
        order.status === "waiting_provider" ||
        order.status === "accepted" ||
        order.status === "in_progress",
    ).length ?? 0;
  const completedOrders =
    orders?.filter((order) => order.status === "completed").length ?? 0;
  const cancelledOrders =
    orders?.filter((order) => order.status === "cancelled").length ?? 0;

  return (
    <PageFrame role="customer" pageClass="customer-orders-page" active="Pesanan">
      <section className="section-heading">
        <span className="eyebrow">CUSTOMER · JASA KITA</span>
        <h1>Pesanan saya</h1>
        <p>Pantau status dan riwayat layanan yang pernah Anda pesan.</p>
      </section>
      {preview ? (
        <div className="notice" role="status">
          Pratinjau halaman pesanan. Data pesanan akan tampil setelah akun dan
          database dihubungkan.
        </div>
      ) : null}
      {orders === null ? (
        <div className="notice" role="alert">
          Riwayat pesanan tidak dapat dimuat. Periksa koneksi, lalu coba
          kembali.
        </div>
      ) : null}
      {newOrderIsVisible ? (
        <p className="notice" role="status">
          Permintaan pesanan berhasil dikirim.
        </p>
      ) : null}

      <div className="customer-orders">
        <div className="stats orders-summary" aria-label="Ringkasan pesanan">
          <div className="stat">
            <span>Total pesanan</span>
            <strong>{preview || orders === null ? "—" : orders.length}</strong>
          </div>
          <div className="stat">
            <span>Sedang berjalan</span>
            <strong>{preview || orders === null ? "—" : activeOrders}</strong>
          </div>
          <div className="stat">
            <span>Selesai</span>
            <strong>{preview || orders === null ? "—" : completedOrders}</strong>
          </div>
          <div className="stat">
            <span>Dibatalkan</span>
            <strong>{preview || orders === null ? "—" : cancelledOrders}</strong>
          </div>
        </div>

        <section className="orders-section" aria-labelledby="orders-list-title">
          <div className="orders-section-heading">
            <h2 id="orders-list-title">Riwayat pesanan</h2>
            <span>
              {preview || orders === null ? "Belum tersedia" : `${orders.length} pesanan`}
            </span>
          </div>
          {orders === null ? null : preview ? (
            <div className="service-empty-state">
              <strong>Riwayat belum terhubung</strong>
              <p>
                Pesanan yang dibuat melalui akun pelanggan akan muncul di sini.
              </p>
              <Link className="btn btn-primary" href="/masuk">
                Masuk sebagai pelanggan
              </Link>
            </div>
          ) : orders.length === 0 ? (
            <div className="service-empty-state">
              <strong>Belum ada pesanan</strong>
              <p>Pesanan layanan yang Anda buat akan muncul di sini.</p>
              <Link className="btn btn-primary" href="/layanan">
                Cari layanan
              </Link>
            </div>
          ) : (
            <OrderList orders={orders} />
          )}
        </section>
      </div>
    </PageFrame>
  );
}
