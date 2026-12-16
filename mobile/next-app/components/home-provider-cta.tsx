import Link from "next/link";

const benefits = [
  "Profil usaha dan layanan yang bisa dikelola sendiri.",
  "Permintaan pelanggan dan jadwal kerja dalam satu tempat.",
  "Riwayat pendapatan yang lebih transparan.",
];

export function HomeProviderCta() {
  return (
    <section
      className="home-section home-join-section"
      aria-labelledby="home-provider-cta-title"
    >
      <div className="home-provider-join">
        <span className="home-provider-join-eyebrow">
          UNTUK PENYEDIA JASA
        </span>
        <h2 id="home-provider-cta-title">
          Punya keahlian? Jadilah bagian dari Jasa Kita
        </h2>
        <p>
          Tawarkan layanan, atur harga, dan terima permintaan pelanggan dari
          satu tempat.
        </p>
        <ul>
          {benefits.map((benefit) => (
            <li key={benefit}>
              <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="2"
                strokeLinecap="round"
                strokeLinejoin="round"
                aria-hidden="true"
              >
                <path d="m5 12 4 4 10-10" />
              </svg>
              {benefit}
            </li>
          ))}
        </ul>
        <div className="home-provider-join-actions">
          <Link className="home-provider-join-primary" href="/provider">
            Buka area penyedia
          </Link>
          <Link className="home-provider-join-secondary" href="/provider/masuk">
            Masuk penyedia
          </Link>
        </div>
      </div>
    </section>
  );
}
