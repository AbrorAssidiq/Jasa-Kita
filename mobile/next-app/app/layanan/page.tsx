import Link from "next/link";
import { connection } from "next/server";

import { CategoryGrid } from "@/components/category-grid";
import { PageFrame } from "@/components/page-frame";
import { getCatalog } from "@/lib/data/catalog";
import { getCustomerContext } from "@/lib/data/customer";
import { previewCategories } from "@/lib/constants/categories";

export const instant = false;

type CatalogPageProps = {
  searchParams: Promise<{ q?: string; category?: string }>;
};

export default async function CatalogPage({ searchParams }: CatalogPageProps) {
  await connection();
  const params = await searchParams;
  const query = typeof params.q === "string" ? params.q.trim().slice(0, 100) : "";
  const categorySlug =
    typeof params.category === "string"
      ? params.category.trim().slice(0, 120)
      : "";
  const [result, customer] = await Promise.all([
    getCatalog(query, categorySlug),
    getCustomerContext(),
  ]);
  const role = customer.status === "ready" ? "customer" : "guest";
  const categories =
    result.status === "ready" ? result.categories : previewCategories;
  const services = result.status === "ready" ? result.services : [];
  const selectedCategory =
    result.status === "ready" ? result.selectedCategory : categorySlug;
  const categoryNotFound =
    result.status === "ready"
      ? result.categoryNotFound
      : Boolean(categorySlug) &&
        !categories.some((category) => category.slug === categorySlug);

  return (
    <PageFrame
      role={role}
      pageClass={
        role === "customer" ? "service-search-page" : "guest-categories-page"
      }
      active="Kategori"
    >
      <section className="section-heading">
        <span className="eyebrow">JELAJAHI LAYANAN</span>
        <h1>Pilih kategori jasa</h1>
        <p>Cari layanan dan penyedia jasa yang sesuai dengan kebutuhan Anda.</p>
      </section>

      <div className="guest-category-layout">
        {result.status === "error" ? (
          <div className="notice" role="alert">
            Data layanan tidak dapat dimuat. Periksa koneksi database, lalu
            coba kembali.
          </div>
        ) : null}
        {result.status === "unconfigured" ? (
          <div className="notice" role="status">
            Katalog pratinjau. Penyedia dan layanan akan muncul setelah database
            dihubungkan.
          </div>
        ) : null}

        <section className="home-section" aria-labelledby="guest-category-title">
          <div className="home-section-heading">
            <h2 id="guest-category-title">Semua kategori</h2>
          </div>
          <CategoryGrid categories={categories} />
        </section>

        <form className="service-filter-form" action="/layanan">
          <div className="service-search-control service-search-control-wide">
            <label htmlFor="service-search">Cari layanan atau penyedia</label>
            <div className="service-search-input">
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-4-4" />
              </svg>
              <input
                id="service-search"
                name="q"
                type="search"
                defaultValue={query}
                maxLength={100}
                placeholder="Contoh: servis AC, pipa bocor..."
              />
              <button className="btn btn-primary" type="submit">
                Cari
              </button>
            </div>
          </div>
          <div className="service-search-control">
            <label htmlFor="service-category">Kategori</label>
            <select
              id="service-category"
              name="category"
              defaultValue={selectedCategory}
            >
              <option value="">Semua kategori</option>
              {categories.map((category) => (
                <option value={category.slug} key={category.id}>
                  {category.name}
                </option>
              ))}
            </select>
          </div>
          <div className="service-filter-actions">
            <button className="btn btn-primary" type="submit">
              Terapkan filter
            </button>
            <Link href="/layanan">Atur ulang</Link>
          </div>
        </form>

        <section
          className="service-search-results"
          aria-labelledby="guest-results-title"
        >
          <div className="service-results-heading">
            <div>
              <h2 id="guest-results-title">Layanan tersedia</h2>
              {result.status === "ready" ? (
                <p>{result.totalServices} layanan ditemukan</p>
              ) : null}
            </div>
          </div>

          {categoryNotFound ? (
            <div className="service-empty-state">
              <strong>Kategori tidak ditemukan</strong>
              <p>Pilih kategori lain atau lihat seluruh layanan.</p>
            </div>
          ) : services.length === 0 ? (
            <div className="service-empty-state">
              <strong>
                {result.status === "ready"
                  ? "Belum ada layanan yang cocok"
                  : "Belum ada layanan untuk ditampilkan"}
              </strong>
              <p>
                {result.status === "ready"
                  ? "Coba ubah kata kunci atau pilih kategori lain."
                  : "Layanan akan muncul di sini setelah data penyedia tersedia."}
              </p>
            </div>
          ) : (
            <div className="service-result-list">
              {services.map((service) => {
                const providerName =
                  service.provider.business_name ||
                  service.provider.display_name;

                return (
                  <article className="service-result-card" key={service.id}>
                    <span className="service-result-avatar" aria-hidden="true">
                      {providerName.slice(0, 1).toUpperCase()}
                    </span>
                    <div className="service-result-content">
                      <div className="service-result-title-row">
                        <div>
                          <span className="service-result-provider">
                            {providerName}
                          </span>
                          <h3>{service.title}</h3>
                        </div>
                      </div>
                      {service.description ? (
                        <p className="service-result-description">
                          {service.description}
                        </p>
                      ) : null}
                      <div className="service-result-meta">
                        <span>
                          {service.category?.name ?? "Layanan jasa"}
                        </span>
                        <span>
                          📍{" "}
                          {service.provider.location ||
                            "Lokasi belum ditentukan"}
                        </span>
                        <strong>
                          Mulai Rp{" "}
                          {new Intl.NumberFormat("id-ID").format(
                            service.base_price,
                          )}
                        </strong>
                      </div>
                      <Link
                        className="guest-service-action"
                        href={`/layanan/${service.id}`}
                      >
                        Lihat layanan
                      </Link>
                    </div>
                  </article>
                );
              })}
            </div>
          )}
        </section>
      </div>
    </PageFrame>
  );
}
