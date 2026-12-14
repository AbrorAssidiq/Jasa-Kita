import Link from "next/link";

import { PageFrame } from "@/components/page-frame";

type ProviderPage = {
  title: string;
  description: string;
  active: string;
  kind: "dashboard" | "orders" | "services" | "form" | "profile" | "income" | "empty";
  emptyTitle?: string;
  emptyDescription?: string;
};

const providerPages: Record<string, ProviderPage> = {
  "": {
    title: "Beranda Provider",
    description: "Kelola layanan, permintaan pelanggan, dan aktivitas usahamu.",
    active: "Beranda",
    kind: "dashboard",
  },
  pesanan: {
    title: "Pesanan masuk",
    description: "Periksa permintaan pelanggan dan pantau pekerjaan aktif.",
    active: "Pesanan",
    kind: "orders",
  },
  "detail-pesanan": {
    title: "Detail pesanan",
    description: "Informasi layanan, pelanggan, dan status pekerjaan.",
    active: "Pesanan",
    kind: "orders",
  },
  "konfirmasi-pesanan": {
    title: "Konfirmasi pesanan",
    description: "Tinjau permintaan yang menunggu tanggapanmu.",
    active: "Pesanan",
    kind: "orders",
  },
  chat: {
    title: "Chat pelanggan",
    description: "Koordinasikan kebutuhan pekerjaan dengan pelanggan.",
    active: "",
    kind: "empty",
    emptyTitle: "Belum ada percakapan",
    emptyDescription: "Percakapan akan muncul setelah data pesanan tersedia.",
  },
  jadwal: {
    title: "Jam operasional",
    description: "Atur ketersediaan waktu layanan untuk pelanggan.",
    active: "",
    kind: "form",
  },
  layanan: {
    title: "Layanan jasa",
    description: "Tinjau daftar layanan dan harga yang tersedia di profilmu.",
    active: "Layanan",
    kind: "services",
  },
  "tambah-layanan": {
    title: "Tambah layanan",
    description: "Atur kategori, nama usaha, deskripsi, dan harga layanan.",
    active: "Layanan",
    kind: "form",
  },
  "edit-layanan": {
    title: "Edit layanan",
    description: "Pastikan informasi layanan yang ditampilkan tetap akurat.",
    active: "Layanan",
    kind: "form",
  },
  verifikasi: {
    title: "Verifikasi Provider",
    description: "Dokumen identitas diperlukan untuk pemeriksaan akun Provider.",
    active: "",
    kind: "form",
  },
  "status-verifikasi": {
    title: "Status verifikasi",
    description: "Pantau pemeriksaan data dan dokumen oleh Admin.",
    active: "",
    kind: "empty",
    emptyTitle: "Status verifikasi belum tersedia",
    emptyDescription: "Status akun akan ditampilkan setelah data Provider terhubung.",
  },
  "progres-pekerjaan": {
    title: "Progres pekerjaan",
    description: "Pantau tahap pengerjaan dan informasikan perkembangan kepada pelanggan.",
    active: "Pesanan",
    kind: "orders",
  },
  "mulai-pekerjaan": {
    title: "Mulai pekerjaan",
    description: "Periksa detail pesanan sebelum pekerjaan dimulai.",
    active: "Pesanan",
    kind: "orders",
  },
  "riwayat-material": {
    title: "Riwayat material",
    description: "Lihat status persetujuan material yang diajukan kepada pelanggan.",
    active: "",
    kind: "empty",
    emptyTitle: "Belum ada pengajuan material",
    emptyDescription: "Pengajuan material akan tercatat setelah data Provider terhubung.",
  },
  "ajukan-material": {
    title: "Ajukan material",
    description: "Rincikan material dan biaya tambahan sebelum pembelian.",
    active: "",
    kind: "form",
  },
  pendapatan: {
    title: "Pendapatan",
    description: "Tinjau pendapatan bersih, transaksi, dan status pencairan.",
    active: "Pendapatan",
    kind: "income",
  },
  "riwayat-transaksi": {
    title: "Riwayat transaksi",
    description: "Rincian pembayaran dan pencairan dana dari pekerjaan.",
    active: "Pendapatan",
    kind: "income",
  },
  pengaturan: {
    title: "Pengaturan Provider",
    description: "Kelola informasi profil, wilayah layanan, dan keamanan akun.",
    active: "Profil",
    kind: "profile",
  },
  profil: {
    title: "Profil usaha",
    description: "Tinjau informasi profil dan wilayah layanan usahamu.",
    active: "Profil",
    kind: "profile",
  },
  notifikasi: {
    title: "Notifikasi",
    description: "Informasi terbaru tentang pesanan dan status akun.",
    active: "",
    kind: "empty",
    emptyTitle: "Belum ada pembaruan",
    emptyDescription: "Notifikasi pesanan dan perubahan status akun akan muncul di sini.",
  },
  ulasan: {
    title: "Ulasan pelanggan",
    description: "Lihat masukan pelanggan setelah pekerjaan selesai.",
    active: "",
    kind: "empty",
    emptyTitle: "Belum ada ulasan",
    emptyDescription: "Ulasan akan tampil setelah data pekerjaan terhubung.",
  },
};

function PreviewNotice() {
  return (
    <p className="provider-notice" role="status">
      Ini pratinjau tampilan. Data Provider belum terhubung dan tidak ada data contoh
      yang ditampilkan.
    </p>
  );
}

function ProviderDashboard() {
  return (
    <>
      <section className="provider-dashboard-hero">
        <div>
          <span className="provider-kicker">DASHBOARD PROVIDER</span>
          <h2>Ruang kerja penyedia</h2>
          <p>Pantau pesanan dan layananmu dari satu tempat.</p>
        </div>
        <div className="provider-dashboard-hero-actions">
          <span className="provider-status-pill">Pratinjau</span>
          <Link className="provider-button provider-button-light" href="/provider/layanan/tambah">
            Tambah layanan
          </Link>
        </div>
      </section>

      <section className="provider-summary-grid" aria-label="Ringkasan aktivitas">
        {[
          ["Layanan aktif", "Saat ini", "/provider/layanan"],
          ["Pesanan baru", "Menunggu tanggapan", "/provider/pesanan"],
          ["Pekerjaan aktif", "Saat ini", "/provider/pesanan"],
        ].map(([label, hint, href]) => (
          <Link className="provider-summary-card" href={href} key={label}>
            <span>
              {label}
              <small>{hint}</small>
            </span>
            <strong aria-label="Belum tersedia">—</strong>
          </Link>
        ))}
        <div className="provider-summary-card provider-summary-card-income">
          <span>
            Nilai pesanan selesai
            <small>Ringkasan pendapatan</small>
          </span>
          <strong aria-label="Belum tersedia">—</strong>
          <small className="provider-summary-footnote">Data tampil setelah sistem terhubung.</small>
        </div>
      </section>

      <section className="provider-verification-summary">
        <div className="provider-verification-summary-copy">
          <span className="provider-kicker">STATUS AKUN</span>
          <h2>Status Provider belum tersedia</h2>
          <p>Informasi verifikasi akan muncul setelah data akun terhubung.</p>
        </div>
        <Link className="provider-button provider-button-outline" href="/provider/status-verifikasi">
          Lihat status
        </Link>
      </section>

      <section className="provider-panel">
        <div className="provider-panel-heading">
          <span className="provider-kicker">AKSES CEPAT</span>
          <h2>Kelola usaha</h2>
        </div>
        <div className="provider-link-list">
          <Link href="/provider/pesanan">
            <span className="provider-empty-icon" aria-hidden="true">1</span>
            <span><strong>Pesanan</strong><small>Periksa permintaan pelanggan</small></span>
          </Link>
          <Link href="/provider/layanan">
            <span className="provider-empty-icon" aria-hidden="true">2</span>
            <span><strong>Layanan</strong><small>Atur jasa yang ditawarkan</small></span>
          </Link>
          <Link href="/provider/profil">
            <span className="provider-empty-icon" aria-hidden="true">3</span>
            <span><strong>Profil usaha</strong><small>Tinjau informasi usahamu</small></span>
          </Link>
        </div>
      </section>
      <PreviewNotice />
    </>
  );
}

function ProviderEmptyState({
  title,
  description,
  href,
  linkText,
}: {
  title: string;
  description: string;
  href?: string;
  linkText?: string;
}) {
  return (
    <section className="provider-empty-card">
      <span className="provider-empty-icon" aria-hidden="true">i</span>
      <h2>{title}</h2>
      <p>{description}</p>
      {href && linkText ? (
        <Link className="provider-button provider-button-outline" href={href}>
          {linkText}
        </Link>
      ) : null}
    </section>
  );
}

function ProviderSection({
  page,
}: {
  page: ProviderPage;
}) {
  if (page.kind === "dashboard") {
    return <ProviderDashboard />;
  }

  if (page.kind === "orders") {
    return (
      <>
        <PreviewNotice />
        <ProviderEmptyState
          title="Data pesanan belum tersedia"
          description="Daftar pesanan dan detail pekerjaan akan tampil setelah data Provider terhubung."
        />
      </>
    );
  }

  if (page.kind === "services") {
    return (
      <>
        <PreviewNotice />
        <section className="provider-panel">
          <div className="provider-panel-heading">
            <span className="provider-kicker">DAFTAR LAYANAN</span>
            <h2>Layanan yang ditawarkan</h2>
          </div>
          <ProviderEmptyState
            title="Belum ada data layanan"
            description="Layanan yang tersimpan akan tampil di bagian ini."
            href="/provider/layanan/tambah"
            linkText="Pratinjau formulir layanan"
          />
        </section>
      </>
    );
  }

  if (page.kind === "profile") {
    return (
      <>
        <PreviewNotice />
        <section className="provider-panel">
          <div className="provider-panel-heading">
            <span className="provider-kicker">INFORMASI USAHA</span>
            <h2>Profil Provider</h2>
          </div>
          <dl className="provider-detail-list">
            {["Nama usaha", "Nomor telepon", "Area layanan", "Deskripsi usaha"].map((item) => (
              <div key={item}><dt>{item}</dt><dd>Belum tersedia</dd></div>
            ))}
          </dl>
          <Link className="provider-button provider-button-outline" href="/provider/pengaturan">
            Lihat pengaturan
          </Link>
        </section>
      </>
    );
  }

  if (page.kind === "income") {
    return (
      <>
        <PreviewNotice />
        <section className="provider-summary-grid" aria-label="Ringkasan pendapatan">
          {["Pendapatan bulan ini", "Menunggu pencairan", "Transaksi"].map((label) => (
            <div className="provider-summary-card" key={label}>
              <span>{label}</span>
              <strong aria-label="Belum tersedia">—</strong>
            </div>
          ))}
        </section>
        <ProviderEmptyState
          title="Belum ada transaksi"
          description="Rincian pembayaran dan pencairan akan tampil setelah data transaksi tersedia."
          href="/provider/riwayat-transaksi"
          linkText="Riwayat transaksi"
        />
      </>
    );
  }

  if (page.kind === "form") {
    return (
      <>
        <PreviewNotice />
        <section className="provider-panel">
          <div className="provider-panel-heading">
            <span className="provider-kicker">FORMULIR PROVIDER</span>
            <h2>{page.title}</h2>
          </div>
          <form>
            {["Nama layanan atau informasi", "Kategori", "Harga atau keterangan"].map((label) => (
              <label className="provider-form-field" key={label}>
                {label}
                <input disabled aria-label={label} placeholder="Belum tersedia di pratinjau" />
              </label>
            ))}
            <button className="provider-button provider-button-primary" type="button" disabled>
              Simpan belum tersedia
            </button>
          </form>
        </section>
      </>
    );
  }

  return (
    <>
      <PreviewNotice />
      <ProviderEmptyState
        title={page.emptyTitle ?? "Data belum tersedia"}
        description={page.emptyDescription ?? "Informasi akan tampil setelah data Provider terhubung."}
        href="/provider"
        linkText="Kembali ke dashboard"
      />
    </>
  );
}

export function ProviderPreviewPage({ slug }: { slug: string[] }) {
  const key = slug.join("/");
  const normalizedKey = key === "dashboard" ? ""
    : key === "layanan/tambah" ? "tambah-layanan"
    : key === "layanan/edit" ? "edit-layanan"
    : key === "pesanan/detail" ? "detail-pesanan"
    : providerPages[key] ? key
    : slug.length > 1 ? slug[0]
    : key;
  const page = providerPages[normalizedKey] ?? {
    title: "Halaman Provider",
    description: "Informasi pada halaman ini belum tersedia.",
    active: "",
    kind: "empty" as const,
    emptyTitle: "Halaman belum tersedia",
    emptyDescription: "Rute ini telah disiapkan untuk pratinjau, namun belum memiliki data atau fitur aktif.",
  };
  const dashboard = page.kind === "dashboard";

  return (
    <PageFrame
      role="provider"
      pageClass={dashboard ? "provider-dashboard-page" : "provider-module-page"}
      active={page.active}
    >
      {dashboard ? null : (
        <div className="section-heading" data-reveal>
          <span className="eyebrow">PROVIDER · JASA KITA</span>
          <h1>{page.title}</h1>
          <p>{page.description}</p>
        </div>
      )}
      <ProviderSection page={page} />
    </PageFrame>
  );
}
