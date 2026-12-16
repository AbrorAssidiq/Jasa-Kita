import Link from "next/link";

import { RatingStars } from "@/components/rating-stars";
import { previewReviews } from "@/lib/constants/preview-home";
import type { PublicReview } from "@/lib/data/reviews";

export function HomeTestimonials({
  reviews,
  preview = false,
}: {
  reviews: PublicReview[];
  preview?: boolean;
}) {
  const items = reviews.length > 0 ? reviews : preview ? previewReviews : [];
  const showingPreview = reviews.length === 0 && preview && items.length > 0;

  return (
    <section className="home-section" aria-labelledby="home-testimonials-title">
      <div className="home-section-heading">
        <div>
          <span className="home-eyebrow">ULASAN PELANGGAN</span>
          <h2 id="home-testimonials-title">Kata mereka tentang Jasa Kita</h2>
        </div>
        {showingPreview ? (
          <span className="home-preview-badge">Contoh</span>
        ) : (
          <Link href="/layanan">
            Lihat layanan <span aria-hidden="true">›</span>
          </Link>
        )}
      </div>

      {items.length === 0 ? (
        <div className="home-provider-empty">
          <span className="home-provider-empty-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z" />
            </svg>
          </span>
          <div>
            <strong>Belum ada ulasan</strong>
            <p>
              Ulasan pelanggan akan tampil di sini setelah ada pesanan selesai
              yang dinilai.
            </p>
          </div>
        </div>
      ) : (
        <div className="home-testimonial-list">
          {items.slice(0, 3).map((review) => (
            <article className="home-testimonial" key={review.id}>
              <div className="home-testimonial-header">
                <span className="home-testimonial-avatar" aria-hidden="true">
                  {review.reviewer_name.slice(0, 1).toUpperCase()}
                </span>
                <div className="home-testimonial-who">
                  <strong>{review.reviewer_name}</strong>
                  <span>Pelanggan · {review.provider_name}</span>
                </div>
              </div>
              <RatingStars rating={review.rating} />
              <p className="home-testimonial-quote">{review.comment}</p>
            </article>
          ))}
        </div>
      )}

      {showingPreview ? (
        <p className="home-preview-note">
          Ulasan di atas adalah contoh tampilan. Ulasan asli muncul setelah
          pelanggan menyelesaikan pesanan.
        </p>
      ) : null}
    </section>
  );
}
