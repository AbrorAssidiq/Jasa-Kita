import Image from "next/image";
import Link from "next/link";

const popularSearches = [
  { label: "Servis AC", query: "servis AC" },
  { label: "Bersih rumah", query: "bersih rumah" },
  { label: "Pindahan", query: "pindahan" },
];

export function HomeHero({ defaultQuery = "" }: { defaultQuery?: string }) {
  return (
    <section className="home-hero" aria-labelledby="home-hero-title">
      <div className="home-hero-top">
        <div className="home-hero-copy">
          <span className="home-hero-eyebrow">
            CEPAT · TERPERCAYA · PROFESIONAL
          </span>
          <h2 id="home-hero-title">Solusi Jasa di Sekitar Anda</h2>
          <p>
            Temukan penyedia terverifikasi untuk kebutuhan rumah dan
            keseharian.
          </p>
        </div>
        <Image
          className="home-hero-image"
          src="/assets/img/hero-transparent.png"
          alt=""
          width={280}
          height={187}
          loading="eager"
        />
      </div>

      <form className="home-hero-search" action="/layanan" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <circle cx="11" cy="11" r="7" />
          <path d="m20 20-4-4" />
        </svg>
        <input
          type="search"
          name="q"
          defaultValue={defaultQuery}
          maxLength={100}
          placeholder="Cari servis AC, katering, pindahan..."
          aria-label="Cari layanan jasa"
        />
        <button type="submit">Cari</button>
      </form>

      <div className="home-hero-tags">
        <span>Populer:</span>
        {popularSearches.map((item) => (
          <Link
            href={`/layanan?q=${encodeURIComponent(item.query)}`}
            key={item.query}
          >
            {item.label}
          </Link>
        ))}
      </div>
    </section>
  );
}
