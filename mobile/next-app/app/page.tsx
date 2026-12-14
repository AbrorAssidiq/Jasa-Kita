import Image from "next/image";
import Link from "next/link";
import { connection } from "next/server";

import { CategoryGrid } from "@/components/category-grid";
import { HomeServiceList } from "@/components/home-service-list";
import { PageFrame } from "@/components/page-frame";
import { getCatalog } from "@/lib/data/catalog";
import { previewCategories } from "@/lib/constants/categories";

export const instant = false;

export default async function Home() {
  await connection();
  const catalog = await getCatalog("", "");
  const categories =
    catalog.status === "ready" ? catalog.categories : previewCategories;
  const services = catalog.status === "ready" ? catalog.services : [];

  return (
    <PageFrame role="guest" pageClass="guest-home-page" active="Beranda">
      <div className="home-app">
        <section className="home-greeting">
          <div>
            <span className="home-eyebrow">JASA KITA · PENGUNJUNG</span>
            <h1>Halo, Pengunjung!</h1>
            <p>Ada yang bisa kami bantu hari ini?</p>
          </div>
          <Link
            className="home-icon-button"
            href="/masuk"
            aria-label="Masuk ke akun"
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="12" cy="8" r="4" />
              <path d="M5 21a7 7 0 0 1 14 0" />
            </svg>
          </Link>
        </section>

        {catalog.status === "error" ? (
          <div className="notice" role="alert">
            Katalog tidak dapat dimuat. Periksa koneksi database, lalu coba
            kembali.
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
          <button
            className="home-search-button"
            type="submit"
            aria-label="Cari layanan"
          >
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M5 12h14 M13 6l6 6-6 6" />
            </svg>
          </button>
        </form>

        <section className="home-promo">
          <div className="home-promo-copy">
            <span>PILIH SESUAI KEBUTUHAN</span>
            <h2>Cari jasa yang tepat, dengan harga jelas.</h2>
            <p>
              Bandingkan jenis layanan, area penyedia, dan harga awal sebelum
              memilih.
            </p>
            <Link className="home-promo-cta" href="/layanan">
              Lihat semua layanan
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 12h14 M13 6l6 6-6 6" />
              </svg>
            </Link>
          </div>
          <Image
            className="home-promo-image"
            src="/assets/img/hero-transparent.png"
            alt=""
            width={280}
            height={187}
            loading="eager"
          />
        </section>

        <section
          className="home-section"
          aria-labelledby="guest-home-categories-title"
        >
          <div className="home-section-heading">
            <div>
              <span className="home-eyebrow">KATEGORI</span>
              <h2 id="guest-home-categories-title">
                Jelajahi berdasarkan kebutuhan
              </h2>
            </div>
            <Link href="/layanan">
              Lihat semua <span aria-hidden="true">›</span>
            </Link>
          </div>
          <CategoryGrid categories={categories} />
        </section>

        <section
          className="home-section"
          aria-labelledby="guest-home-providers-title"
        >
          <div className="home-section-heading">
            <div>
              <span className="home-eyebrow">LAYANAN AKTIF</span>
              <h2 id="guest-home-providers-title">Layanan dari penyedia</h2>
            </div>
            <Link href="/layanan">
              Lihat semua <span aria-hidden="true">›</span>
            </Link>
          </div>
          <HomeServiceList
            services={services}
            unavailable={catalog.status !== "ready"}
          />
        </section>

        <section className="home-trust" aria-label="Keunggulan Jasa Kita">
          <div className="home-trust-item">
            <span className="home-trust-icon" aria-hidden="true">
              ✓
            </span>
            <span>Akun penyedia disetujui</span>
          </div>
          <div className="home-trust-item">
            <span className="home-trust-icon" aria-hidden="true">
              ◉
            </span>
            <span>Harga awal ditampilkan</span>
          </div>
          <div className="home-trust-item">
            <span className="home-trust-icon" aria-hidden="true">
              ⌖
            </span>
            <span>Pilihan kategori jelas</span>
          </div>
        </section>
      </div>
    </PageFrame>
  );
}
