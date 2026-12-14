import Link from "next/link";

import { PageFrame } from "@/components/page-frame";

export default function GuestProfilePage() {
  return (
    <PageFrame
      role="guest"
      pageClass="guest-profile-page"
      active="Profil Saya"
    >
      <section className="section-heading">
        <span className="eyebrow">AKUN JASA KITA</span>
        <h1>Profil Saya</h1>
        <p>Masuk atau buat akun untuk mengelola profil dan pesanan Anda.</p>
      </section>
      <div className="guest-profile-content">
        <section
          className="guest-profile-card"
          aria-labelledby="guest-profile-title"
        >
          <span className="guest-profile-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="8" r="4" />
              <path d="M5 21a7 7 0 0 1 14 0" />
            </svg>
          </span>
          <h2 id="guest-profile-title">
            Anda sedang menjelajah sebagai pengunjung
          </h2>
          <p>
            Masuk untuk melihat profil, mengelola informasi akun, dan
            melanjutkan pesanan jasa.
          </p>
          <div className="guest-profile-actions">
            <Link className="btn btn-primary" href="/masuk">
              Masuk sebagai pelanggan
            </Link>
            <Link className="btn btn-outline" href="/daftar">
              Buat akun
            </Link>
          </div>
        </section>

        <section
          className="guest-profile-benefits"
          aria-labelledby="guest-benefits-title"
        >
          <h2 id="guest-benefits-title">Dengan akun Jasa Kita, Anda dapat</h2>
          <ul>
            <li>Memesan dan memantau layanan jasa.</li>
            <li>Menghubungi penyedia jasa melalui fitur pesan.</li>
            <li>Menyimpan informasi profil dan lokasi Anda.</li>
          </ul>
        </section>
      </div>
    </PageFrame>
  );
}
