import Link from "next/link";

type AdminPage = {
  title: string;
  description: string;
  active: string;
  category: "list" | "report" | "settings" | "detail";
};

const adminPages: Record<string, AdminPage> = {
  pesanan: { title: "Data Pesanan", description: "Pantau pesanan, status pekerjaan, pelanggan, dan provider.", active: "Data Pesanan", category: "list" },
  pelanggan: { title: "Data Pelanggan", description: "Tinjau data akun pelanggan yang terdaftar.", active: "Data Pelanggan", category: "list" },
  pengguna: { title: "Data Pelanggan", description: "Tinjau data akun pelanggan yang terdaftar.", active: "Data Pelanggan", category: "list" },
  provider: { title: "Data Provider", description: "Tinjau akun Provider dan status layanannya.", active: "Data Provider", category: "list" },
  layanan: { title: "Layanan Jasa", description: "Tinjau layanan yang terdaftar di platform.", active: "Layanan Jasa", category: "list" },
  "detail-layanan": { title: "Detail Layanan", description: "Informasi layanan yang dipilih.", active: "Layanan Jasa", category: "detail" },
  pembayaran: { title: "Transaksi", description: "Pantau pembayaran dan status transaksi.", active: "Transaksi", category: "list" },
  komisi: { title: "Komisi", description: "Ringkasan komisi dari transaksi platform.", active: "Transaksi", category: "report" },
  "detail-pembayaran": { title: "Detail Transaksi", description: "Rincian pembayaran yang dipilih.", active: "Transaksi", category: "detail" },
  "detail-pengguna": { title: "Detail Pengguna", description: "Informasi akun pengguna yang dipilih.", active: "Data Pelanggan", category: "detail" },
  "detail-pesanan": { title: "Detail Pesanan", description: "Rincian pesanan yang dipilih.", active: "Data Pesanan", category: "detail" },
  pendapatan: { title: "Pendapatan", description: "Ringkasan pendapatan platform.", active: "Transaksi", category: "report" },
  refund: { title: "Pembatalan & Refund", description: "Tinjau permintaan pembatalan dan pengembalian dana.", active: "Pembatalan", category: "list" },
  "detail-refund": { title: "Detail Refund", description: "Rincian permintaan pengembalian dana.", active: "Pembatalan", category: "detail" },
  "pesan-masuk": { title: "Pengaduan & Pesan Masuk", description: "Tinjau pesan yang masuk kepada Admin.", active: "Pengaduan", category: "list" },
  "detail-pesan": { title: "Detail Pesan", description: "Rincian pesan yang dipilih.", active: "Pengaduan", category: "detail" },
  ulasan: { title: "Rating & Ulasan", description: "Tinjau ulasan pelanggan untuk layanan.", active: "Rating & Ulasan", category: "list" },
  verifikasi: { title: "Verifikasi Provider", description: "Periksa pengajuan verifikasi akun Provider.", active: "Data Provider", category: "list" },
  "detail-verifikasi": { title: "Detail Verifikasi", description: "Rincian pengajuan verifikasi Provider.", active: "Data Provider", category: "detail" },
  kategori: { title: "Kategori Layanan", description: "Kelola kategori yang tersedia di katalog.", active: "Layanan Jasa", category: "settings" },
  banner: { title: "Banner Beranda", description: "Kelola konten promosi yang ditampilkan di beranda.", active: "Layanan Jasa", category: "settings" },
  "hak-akses": { title: "Hak Akses", description: "Tinjau peran dan akses Admin.", active: "Pengaturan", category: "settings" },
  pengaturan: { title: "Pengaturan", description: "Tinjau konfigurasi platform Jasa Kita.", active: "Pengaturan", category: "settings" },
  database: { title: "Status Database", description: "Informasi koneksi dan kesiapan database.", active: "Pengaturan", category: "settings" },
  "status-sistem": { title: "Status Sistem", description: "Pantau status layanan aplikasi.", active: "Pengaturan", category: "settings" },
  "log-aktivitas": { title: "Log Aktivitas", description: "Riwayat aktivitas Admin pada platform.", active: "Pengaturan", category: "list" },
  notifikasi: { title: "Notifikasi", description: "Pembaruan aktivitas dan status sistem.", active: "Pengaturan", category: "list" },
  profil: { title: "Profil Admin", description: "Informasi profil administrator.", active: "Pengaturan", category: "settings" },
  "panduan-admin": { title: "Panduan Admin", description: "Panduan penggunaan panel administrasi.", active: "Pengaturan", category: "detail" },
  bantuan: { title: "Bantuan", description: "Informasi bantuan untuk administrator.", active: "Pengaturan", category: "detail" },
  laporan: { title: "Laporan Platform", description: "Ringkasan data operasional platform.", active: "Laporan", category: "report" },
  "laporan-keuangan": { title: "Laporan Keuangan", description: "Ringkasan data transaksi dan pendapatan.", active: "Laporan", category: "report" },
  "laporan-pesanan": { title: "Laporan Pesanan", description: "Ringkasan data pesanan dan status pekerjaan.", active: "Laporan", category: "report" },
};

function AdminPageHeading({ title, description }: { title: string; description: string }) {
  return (
    <header className="admin-module-heading">
      <div>
        <span className="admin-eyebrow">Jasa Kita · Area Administrasi</span>
        <h1>{title}</h1>
        <p>{description}</p>
      </div>
      <span className="admin-role-pill">Pratinjau</span>
    </header>
  );
}

function AdminEmpty({ title, description }: { title: string; description: string }) {
  return (
    <div className="admin-empty">
      <strong>{title}</strong>
      <span>{description}</span>
    </div>
  );
}

export function AdminDashboard() {
  return (
    <div className="admin-dashboard">
      <header className="admin-dashboard-heading">
        <div>
          <span className="admin-eyebrow">Jasa Kita · Area Administrasi</span>
          <h1>Dashboard Admin</h1>
          <p>Ringkasan kondisi dan aktivitas platform Jasa Kita.</p>
        </div>
        <span className="admin-period-label">Mode pratinjau</span>
      </header>

      <p className="admin-alert" role="status">
        Tampilan Admin sudah disiapkan. Data belum terhubung, sehingga angka dan daftar
        ditampilkan kosong—bukan data contoh.
      </p>

      <section className="admin-stats" aria-label="Ringkasan platform">
        {[
          ["Total Pelanggan", "/admin/pelanggan"],
          ["Total Provider", "/admin/provider"],
          ["Total Pesanan", "/admin/pesanan"],
          ["Perlu Ditinjau", "/admin/verifikasi"],
        ].map(([label, href]) => (
          <Link className="admin-stat-card" href={href} key={label}>
            <span className="admin-stat-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" /></svg>
            </span>
            <span className="admin-stat-copy">
              <span>{label}</span>
              <strong aria-label="Belum tersedia">—</strong>
              <small>Belum tersedia</small>
            </span>
          </Link>
        ))}
      </section>

      <div className="admin-dashboard-grid">
        <section className="admin-card">
          <div className="admin-card-heading">
            <div><h2>Tren pesanan</h2><p>Ringkasan aktivitas bulanan</p></div>
          </div>
          <AdminEmpty title="Data pesanan belum tersedia" description="Grafik akan tampil setelah data terhubung." />
        </section>
        <section className="admin-card">
          <div className="admin-card-heading">
            <div><h2>Aktivitas terbaru</h2><p>Pesanan dan aktivitas yang baru tercatat</p></div>
            <Link href="/admin/pesanan">Semua pesanan →</Link>
          </div>
          <AdminEmpty title="Belum ada aktivitas" description="Aktivitas platform akan muncul setelah data tersedia." />
        </section>
      </div>

      <section>
        <div className="admin-card-heading">
          <div><h2>Akses cepat</h2><p>Pintasan ke halaman administrasi utama.</p></div>
        </div>
        <div className="admin-quick-actions">
          {[
            ["Verifikasi Provider", "/admin/verifikasi"],
            ["Data Pesanan", "/admin/pesanan"],
            ["Data Pelanggan", "/admin/pelanggan"],
            ["Laporan", "/admin/laporan"],
          ].map(([label, href]) => (
            <Link className="admin-quick-action" href={href} key={href}>
              <span className="admin-quick-action-icon" aria-hidden="true">→</span>
              <span><strong>{label}</strong><span>Buka halaman</span></span>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
}

export function AdminModulePage({
  slug,
  providerMode = false,
}: {
  slug: string[];
  providerMode?: boolean;
}) {
  const key = providerMode ? "provider" : slug.join("/");
  const page = adminPages[key] ?? adminPages[slug[0]] ?? {
    title: slug.length ? "Detail " + slug[slug.length - 1].replaceAll("-", " ") : "Halaman Admin",
    description: "Informasi pada halaman administrasi ini.",
    active: "Dashboard",
    category: "detail" as const,
  };
  const detail = page.category === "detail";

  return (
    <div className="admin-module-page">
      <AdminPageHeading title={page.title} description={page.description} />
      <p className="admin-alert" role="status">
        Data belum terhubung. Konten ini merupakan pratinjau antarmuka tanpa data contoh.
      </p>

      {page.category === "report" ? (
        <section className="admin-stats" aria-label="Ringkasan laporan">
          {["Total transaksi", "Pesanan selesai", "Pendapatan", "Periode laporan"].map((label) => (
            <div className="admin-stat-card" key={label}>
              <span className="admin-stat-copy"><span>{label}</span><strong>—</strong><small>Belum tersedia</small></span>
            </div>
          ))}
        </section>
      ) : null}

      {page.category === "settings" ? (
        <section className="admin-card">
          <div className="admin-card-heading">
            <div><h2>{page.title}</h2><p>Pengaturan dapat dikelola setelah sistem data diaktifkan.</p></div>
          </div>
          <div className="admin-empty">
            <strong>Pengaturan belum tersedia</strong>
            <span>Belum ada konfigurasi yang dimuat atau diubah.</span>
          </div>
          <button className="admin-order-button" type="button" disabled>Pengaturan belum aktif</button>
        </section>
      ) : (
        <section className="admin-orders-panel">
          <div className="admin-card-heading">
            <div>
              <h2>{detail ? "Informasi detail" : "Daftar " + page.title.replace(/^Data /, "")}</h2>
              <p>{detail ? "Detail akan tersedia setelah data dimuat." : "Cari, filter, dan tinjau data platform."}</p>
            </div>
          </div>
          {!detail ? (
            <div className="admin-order-filters" aria-label="Filter data (pratinjau)">
              <label>
                <span>Pencarian</span>
                <input type="search" placeholder="Cari data..." disabled />
              </label>
              <label>
                <span>Status</span>
                <select disabled defaultValue=""><option value="">Semua status</option></select>
              </label>
              <button className="admin-order-button" type="button" disabled>Filter belum aktif</button>
            </div>
          ) : null}
          <AdminEmpty
            title={detail ? "Detail belum tersedia" : "Belum ada data untuk ditampilkan"}
            description={detail
              ? "Pilih data dari daftar setelah database terhubung."
              : "Daftar ini akan terisi setelah data platform tersedia."}
          />
        </section>
      )}
      <Link className="admin-order-back" href="/admin">← Kembali ke Dashboard</Link>
    </div>
  );
}

export function getAdminPageActive(slug: string[]) {
  return adminPages[slug.join("/")]?.active ?? adminPages[slug[0]]?.active ?? "Dashboard";
}
