const steps = [
  {
    number: "01",
    title: "Cari layanan",
    description: "Pilih kategori atau ketik kebutuhan Anda.",
    icon: "M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14z M20 20l-4-4",
  },
  {
    number: "02",
    title: "Bandingkan penyedia",
    description: "Lihat harga awal, lokasi, dan ulasan pelanggan.",
    icon: "M12 3v18 M7 7l-3 7h6z M17 7l-3 7h6z M8 21h8",
  },
  {
    number: "03",
    title: "Pesan & pantau",
    description: "Ajukan pesanan dan ikuti perkembangan pekerjaan.",
    icon: "M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z M9 8h6 M9 12h4",
  },
];

export function HomeHowItWorks() {
  return (
    <section className="home-section" aria-labelledby="home-how-title">
      <div className="home-section-heading">
        <div>
          <span className="home-eyebrow">CARA KERJA</span>
          <h2 id="home-how-title">Pesan jasa dalam 3 langkah</h2>
        </div>
      </div>
      <ol className="home-steps">
        {steps.map((step) => (
          <li className="home-step" key={step.number}>
            <span className="home-step-icon" aria-hidden="true">
              <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                strokeWidth="1.8"
                strokeLinecap="round"
                strokeLinejoin="round"
              >
                <path d={step.icon} />
              </svg>
            </span>
            <span className="home-step-number" aria-hidden="true">
              {step.number}
            </span>
            <strong>{step.title}</strong>
            <p>{step.description}</p>
          </li>
        ))}
      </ol>
    </section>
  );
}
