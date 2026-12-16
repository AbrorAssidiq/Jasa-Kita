import Link from "next/link";
import { connection } from "next/server";

import { CategoryGrid } from "@/components/category-grid";
import { HomeHero } from "@/components/home-hero";
import { HomeHowItWorks } from "@/components/home-how-it-works";
import { HomeProviderCta } from "@/components/home-provider-cta";
import { HomeTestimonials } from "@/components/home-testimonials";
import { PageFrame } from "@/components/page-frame";
import { TopProviderList } from "@/components/top-provider-list";
import { previewCategories } from "@/lib/constants/categories";
import { getCatalog } from "@/lib/data/catalog";
import { getPublicReviews } from "@/lib/data/reviews";

export const instant = false;

export default async function Home() {
  await connection();
  const [catalog, reviews] = await Promise.all([
    getCatalog("", ""),
    getPublicReviews(3),
  ]);
  const categories =
    catalog.status === "ready" ? catalog.categories : previewCategories;
  const services = catalog.status === "ready" ? catalog.services : [];
  const previewCatalog = catalog.status === "unconfigured";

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

        <HomeHero />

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
              <span className="home-eyebrow">PENYEDIA PILIHAN</span>
              <h2 id="guest-home-providers-title">Penyedia jasa terbaik</h2>
            </div>
            <Link href="/layanan">
              Lihat semua <span aria-hidden="true">›</span>
            </Link>
          </div>
          <TopProviderList
            services={services}
            unavailable={catalog.status !== "ready"}
            preview={previewCatalog}
          />
        </section>

        <HomeHowItWorks />

        <HomeTestimonials
          reviews={reviews.reviews}
          preview={reviews.status === "unconfigured"}
        />

        <HomeProviderCta />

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
