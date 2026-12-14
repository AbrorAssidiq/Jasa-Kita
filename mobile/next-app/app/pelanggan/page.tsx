import Link from "next/link";
import { connection } from "next/server";

import { CategoryGrid } from "@/components/category-grid";
import { CustomerGate } from "@/components/customer-gate";
import { HomeServiceList } from "@/components/home-service-list";
import { PageFrame } from "@/components/page-frame";
import { getCatalog } from "@/lib/data/catalog";
import { getCustomerContext, getCustomerOrders } from "@/lib/data/customer";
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
  const activeOrder = orders?.find(
    (order) =>
      order.status === "waiting_provider" ||
      order.status === "accepted" ||
      order.status === "in_progress",
  );
  const catalog = await getCatalog("", "");
  const categories =
    catalog.status === "ready" ? catalog.categories : previewCategories;
  const services = catalog.status === "ready" ? catalog.services : [];

  return (
    <PageFrame
      role="customer"
      pageClass="customer-home-page"
      active="Dashboard"
    >
      <div className="customer-home">
        <section className="home-greeting">
          <div>
            <span className="home-eyebrow">
              JASA KITA · PELANGGAN{preview ? " · PRATINJAU" : ""}
            </span>
            <h1>
              Halo,{" "}
              {customer.status === "ready"
                ? customer.profile.full_name || "Pelanggan"
                : "Pelanggan"}
              !
            </h1>
            <p>
              {preview
                ? "Tampilan pratinjau. Data akun dan pesanan belum terhubung."
                : "Temukan penyedia yang sesuai dengan kebutuhan Anda."}
            </p>
          </div>
          <Link
            className="home-notification"
            href="/pelanggan/pesanan"
            aria-label="Lihat pesanan"
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
              <path d="M10 21h4" />
            </svg>
          </Link>
        </section>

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

        <form className="home-search" action="/layanan" role="search">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
          </svg>
          <input
            type="search"
            name="q"
            placeholder="Contoh: servis AC, katering, pindahan"
            aria-label="Cari layanan jasa"
          />
          <button className="home-search-action" type="submit">
            Cari
          </button>
        </form>

        {preview ? (
          <section className="customer-next-step">
            <div>
              <strong>Pesanan aktif akan ditampilkan di sini</strong>
              <p>
                Hubungkan akun pelanggan untuk melihat status permintaan
                layanan.
              </p>
            </div>
            <Link href="/masuk">
              Masuk <span aria-hidden="true">→</span>
            </Link>
          </section>
        ) : activeOrder ? (
          <section className="customer-active-order">
            <div className="customer-active-order-heading">
              <h2>Pesanan aktif</h2>
              <span>
                {activeOrder.status === "waiting_provider"
                  ? "Menunggu konfirmasi"
                  : activeOrder.status === "accepted"
                    ? "Pesanan diterima"
                    : "Sedang dikerjakan"}
              </span>
            </div>
            <strong>{activeOrder.service_title}</strong>
            <p>{activeOrder.provider_name}</p>
            <Link href="/pelanggan/pesanan">
              Lihat perkembangan pesanan <span aria-hidden="true">→</span>
            </Link>
          </section>
        ) : (
          <section className="customer-next-step">
            <div>
              <strong>Belum ada pesanan aktif</strong>
              <p>Cari layanan dan bandingkan penyedia sebelum memesan.</p>
            </div>
            <Link href="/layanan">
              Mulai mencari <span aria-hidden="true">→</span>
            </Link>
          </section>
        )}

        <section className="home-section" aria-labelledby="home-categories-title">
          <div className="home-section-heading">
            <div>
              <span className="home-eyebrow">PILIH KEBUTUHAN</span>
              <h2 id="home-categories-title">Jelajahi kategori jasa</h2>
            </div>
            <Link href="/layanan">
              Lihat semua <span aria-hidden="true">›</span>
            </Link>
          </div>
          <CategoryGrid categories={categories} />
        </section>

        <section className="home-section" aria-labelledby="home-providers-title">
          <div className="home-section-heading">
            <h2 id="home-providers-title">Layanan dari penyedia</h2>
            <Link href="/layanan">
              Lihat semua <span aria-hidden="true">›</span>
            </Link>
          </div>
          <HomeServiceList
            services={services}
            unavailable={catalog.status !== "ready"}
          />
        </section>
      </div>
    </PageFrame>
  );
}
