import Link from "next/link";

export function SetupNotice({
  title = "Hubungkan Supabase untuk melanjutkan",
  children = "Fitur ini membutuhkan database dan autentikasi Supabase. Kode dan migration sudah disiapkan, tetapi belum ada koneksi aktif.",
}: {
  title?: string;
  children?: string;
}) {
  return (
    <section className="setup-notice" role="status">
      <span className="setup-notice-icon" aria-hidden="true">
        i
      </span>
      <div>
        <h2>{title}</h2>
        <p>{children}</p>
        <Link href="/#integrasi">Lihat langkah konfigurasi</Link>
      </div>
    </section>
  );
}
