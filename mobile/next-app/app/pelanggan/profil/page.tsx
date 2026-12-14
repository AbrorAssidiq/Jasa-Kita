import Link from "next/link";
import { connection } from "next/server";

import { CustomerGate } from "@/components/customer-gate";
import { PageFrame } from "@/components/page-frame";
import { getCustomerContext, getCustomerOrders } from "@/lib/data/customer";

export const instant = false;

export default async function CustomerProfilePage() {
  await connection();
  const customer = await getCustomerContext();

  if (
    customer.status !== "ready" &&
    customer.status !== "unconfigured"
  ) {
    return (
      <PageFrame
        role="customer"
        pageClass="customer-profile-page"
        active="Profil"
      >
        <section className="section-heading">
          <span className="eyebrow">AKUN PELANGGAN</span>
          <h1>Profil saya</h1>
          <p>Kelola informasi akun dan lihat aktivitas Anda di Jasa Kita.</p>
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
  const total = orders?.length ?? 0;
  const active = orders?.filter(
    (order) =>
      order.status === "waiting_provider" ||
      order.status === "accepted" ||
      order.status === "in_progress",
  ).length;
  const completed = orders?.filter(
    (order) => order.status === "completed",
  ).length;
  const profileName =
    customer.status === "ready"
      ? customer.profile.full_name || "Pelanggan"
      : "Pelanggan";
  const email =
    customer.status === "ready"
      ? customer.user.email || "Email belum tersedia"
      : "Belum terhubung";
  const joinedAt =
    customer.status === "ready"
      ? new Intl.DateTimeFormat("id-ID", {
          day: "numeric",
          month: "short",
          year: "numeric",
        }).format(new Date(customer.profile.created_at))
      : "";

  return (
    <PageFrame
      role="customer"
      pageClass="customer-profile-page"
      active="Profil"
    >
      <section className="section-heading">
        <span className="eyebrow">AKUN PELANGGAN</span>
        <h1>Profil saya</h1>
        <p>Kelola informasi akun dan lihat aktivitas Anda di Jasa Kita.</p>
      </section>

      {preview ? (
        <div className="notice" role="status">
          Pratinjau profil. Informasi akun akan muncul setelah Supabase
          dihubungkan.
        </div>
      ) : null}
      {orders === null ? (
        <div className="notice" role="alert">
          Ringkasan pesanan tidak dapat dimuat. Coba muat ulang halaman.
        </div>
      ) : null}

      <div className="customer-profile">
        <section className="profile-hero" aria-label="Ringkasan profil">
          <div className="profile-identity">
            <div className="profile-avatar" aria-hidden="true">
              {preview ? "?" : profileName.slice(0, 1).toUpperCase()}
            </div>
            <div>
              <span className="profile-role">
                {preview ? "Pratinjau akun pelanggan" : "Akun pelanggan"}
              </span>
              <h2>{profileName}</h2>
              <p>{email}</p>
            </div>
          </div>
          <Link
            className="btn profile-edit-link"
            href={preview ? "/masuk" : "/pelanggan/profil/edit"}
          >
            {preview ? "Masuk untuk mengedit" : "Edit profil"}{" "}
            <span aria-hidden="true">→</span>
          </Link>
          {joinedAt ? (
            <span className="profile-member-since">Bergabung {joinedAt}</span>
          ) : null}
        </section>

        <section className="profile-stats" aria-label="Ringkasan pesanan">
          <div className="profile-stat">
            <span>Total pesanan</span>
            <strong>{preview || orders === null ? "—" : total}</strong>
          </div>
          <div className="profile-stat">
            <span>Sedang berjalan</span>
            <strong>
              {preview || orders === null ? "—" : (active ?? 0)}
            </strong>
          </div>
          <div className="profile-stat">
            <span>Pesanan selesai</span>
            <strong>
              {preview || orders === null ? "—" : (completed ?? 0)}
            </strong>
          </div>
        </section>

        <div className="profile-sections">
          <section className="profile-card" aria-labelledby="profile-info-title">
            <div className="profile-card-heading">
              <div>
                <span className="eyebrow">DATA AKUN</span>
                <h2 id="profile-info-title">Informasi pribadi</h2>
              </div>
            </div>
            <dl className="profile-details">
              <div>
                <dt>Nama lengkap</dt>
                <dd>{preview ? "Belum tersedia" : profileName}</dd>
              </div>
              <div>
                <dt>Email</dt>
                <dd>{email}</dd>
              </div>
              <div>
                <dt>Nomor telepon</dt>
                <dd>
                  {customer.status === "ready"
                    ? customer.profile.phone || "Belum ditambahkan"
                    : "Belum tersedia"}
                </dd>
              </div>
              <div>
                <dt>Lokasi</dt>
                <dd>
                  {customer.status === "ready"
                    ? customer.profile.location || "Belum ditambahkan"
                    : "Belum tersedia"}
                </dd>
              </div>
            </dl>
          </section>

          <section className="profile-card" aria-labelledby="profile-menu-title">
            <div className="profile-card-heading">
              <div>
                <span className="eyebrow">AKTIVITAS</span>
                <h2 id="profile-menu-title">Akses cepat</h2>
              </div>
            </div>
            <nav className="profile-menu" aria-label="Akses cepat profil">
              <Link className="profile-menu-item" href="/pelanggan/pesanan">
                <span className="profile-menu-icon" aria-hidden="true">
                  ≡
                </span>
                <span>
                  <strong>Riwayat pesanan</strong>
                  <small>Pantau layanan yang pernah Anda pesan</small>
                </span>
                <span className="profile-menu-arrow" aria-hidden="true">
                  ›
                </span>
              </Link>
              {preview ? (
                <Link
                  className="profile-menu-item"
                  href="/masuk"
                >
                  <span className="profile-menu-icon" aria-hidden="true">
                    ↪
                  </span>
                  <span>
                    <strong>Masuk ke akun</strong>
                    <small>Hubungkan akun pelanggan Anda</small>
                  </span>
                  <span className="profile-menu-arrow" aria-hidden="true">
                    ›
                  </span>
                </Link>
              ) : null}
            </nav>
          </section>
        </div>
      </div>
    </PageFrame>
  );
}
