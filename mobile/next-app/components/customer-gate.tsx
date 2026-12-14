import Link from "next/link";

import type { CustomerContext } from "@/lib/data/customer";
import { SetupNotice } from "@/components/setup-notice";

export function CustomerGate({ status }: { status: CustomerContext["status"] }) {
  if (status === "unconfigured") {
    return <SetupNotice />;
  }
  if (status === "unauthenticated") {
    return (
      <section className="service-empty-state">
        <h2>Masuk untuk melihat akun pelanggan</h2>
        <p>Riwayat pesanan dan informasi profil hanya tersedia untuk akun Anda.</p>
        <div className="inline-actions">
          <Link className="btn btn-primary" href="/masuk?next=/pelanggan">
            Masuk
          </Link>
          <Link className="btn btn-outline" href="/daftar">
            Buat akun
          </Link>
        </div>
      </section>
    );
  }
  if (status === "wrong_role") {
    return (
      <section className="service-empty-state" role="alert">
        <h2>Area ini khusus akun pelanggan</h2>
        <p>Masuk menggunakan akun pelanggan untuk mengakses fitur ini.</p>
        <Link className="btn btn-outline" href="/masuk">
          Kembali ke halaman masuk
        </Link>
      </section>
    );
  }
  if (status === "error") {
    return (
      <section className="service-empty-state" role="alert">
        <h2>Data akun tidak dapat dimuat</h2>
        <p>Periksa konfigurasi dan koneksi Supabase, lalu coba kembali.</p>
      </section>
    );
  }

  return null;
}
