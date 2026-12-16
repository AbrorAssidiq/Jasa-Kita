import Link from "next/link";
import { connection } from "next/server";

import { PageFrame } from "@/components/page-frame";
import { TopProviderList } from "@/components/top-provider-list";
import { previewTopProviders } from "@/lib/constants/preview-home";
import { getCatalog } from "@/lib/data/catalog";
import { getCustomerContext } from "@/lib/data/customer";

export const instant = false;

type HomeRepairProvidersPageProps = {
  searchParams: Promise<{ q?: string }>;
};

export default async function HomeRepairProvidersPage({
  searchParams,
}: HomeRepairProvidersPageProps) {
  await connection();
  const params = await searchParams;
  const query =
    typeof params.q === "string" ? params.q.trim().slice(0, 100) : "";

  const [result, customer] = await Promise.all([
    getCatalog(query, "rumah-bangunan"),
    getCustomerContext(),
  ]);
  const role = customer.status === "ready" ? "customer" : "guest";
  const services = result.status === "ready" ? result.services : [];
  const preview = result.status === "unconfigured";
  const previewProviders = preview
    ? previewTopProviders.filter(
        (provider) => provider.categorySlug === "rumah-bangunan",
      )
    : [];
  const providerCount = preview
    ? previewProviders.length
    : new Set(services.map((service) => service.provider.id)).size;

  return (
    <PageFrame
      role={role}
      pageClass={`${
        role === "customer" ? "service-search-page" : "guest-categories-page"
      } provider-directory-page`}
      active="Kategori"
    >
      <section className="section-heading">
        <span className="eyebrow">RUMAH &amp; BANGUNAN</span>
        <h1>Provider perbaikan rumah</h1>
        <p>
          Temukan provider untuk AC, pipa, listrik, atap, dan kebutuhan
          perbaikan rumah lainnya.
        </p>
      </section>

      <div className="guest-category-layout">
        {result.status === "error" ? (
          <div className="notice" role="alert">
            Data provider tidak dapat dimuat. Periksa koneksi database, lalu
            coba kembali.
          </div>
        ) : null}

        {preview ? (
          <div className="notice" role="status">
            Tampilan pratinjau. Provider contoh ditandai &ldquo;Contoh&rdquo;
            dan akan diganti data asli setelah database terhubung.
          </div>
        ) : null}

        <form
          className="service-filter-form"
          action="/kategori/rumah-bangunan"
        >
          <div className="service-search-control service-search-control-wide">
            <label htmlFor="home-repair-search">
              Cari nama provider atau jenis perbaikan
            </label>
            <div className="service-search-input">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-4-4" />
              </svg>
              <input
                id="home-repair-search"
                name="q"
                type="search"
                defaultValue={query}
                maxLength={100}
                placeholder="Contoh: AC, pipa bocor, listrik..."
              />
              <button className="btn btn-primary" type="submit">
                Cari
              </button>
            </div>
          </div>
          {query ? (
            <div className="service-filter-actions">
              <Link href="/kategori/rumah-bangunan">
                Tampilkan semua provider
              </Link>
            </div>
          ) : null}
        </form>

        <section
          className="service-search-results"
          aria-labelledby="home-repair-providers-title"
        >
          <div className="service-results-heading">
            <div>
              <h2 id="home-repair-providers-title">Daftar provider</h2>
              {result.status === "ready" || preview ? (
                <p>{providerCount} provider ditemukan</p>
              ) : null}
            </div>
          </div>

          <TopProviderList
            services={services}
            unavailable={result.status !== "ready"}
            preview={preview}
            previewProviders={previewProviders}
            limit={10}
            emptyTitle={
              query
                ? "Provider tidak ditemukan"
                : "Belum ada provider perbaikan rumah"
            }
            emptyDescription={
              query
                ? "Coba kata kunci lain, misalnya AC, pipa, listrik, atau atap."
                : "Provider perbaikan rumah akan tampil setelah layanan aktif tersedia."
            }
          />
        </section>
      </div>
    </PageFrame>
  );
}
