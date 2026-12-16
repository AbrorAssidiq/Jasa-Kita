const starPath =
  "M12 3.6l2.6 5.2 5.8.8-4.2 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8L3.6 9.6l5.8-.8z";

const compactNumber = new Intl.NumberFormat("id-ID", {
  notation: "compact",
  maximumFractionDigits: 1,
});

export function RatingStars({
  rating,
  reviewCount,
  className,
}: {
  rating: number | null;
  reviewCount?: number;
  className?: string;
}) {
  if (rating === null || Number.isNaN(rating)) {
    return <span className="home-rating-empty">Penyedia baru</span>;
  }

  const rounded = Math.round(rating);
  const hasReviews = typeof reviewCount === "number" && reviewCount > 0;

  return (
    <span
      className={`home-rating${className ? ` ${className}` : ""}`}
      aria-label={`Rating ${rating.toFixed(1)} dari 5${
        hasReviews ? `, ${reviewCount} ulasan` : ""
      }`}
    >
      <span className="home-rating-stars" aria-hidden="true">
        {[1, 2, 3, 4, 5].map((star) => (
          <svg
            viewBox="0 0 24 24"
            className={star <= rounded ? "is-filled" : undefined}
            key={star}
          >
            <path d={starPath} />
          </svg>
        ))}
      </span>
      <strong>{rating.toFixed(1)}</strong>
      {hasReviews ? (
        <small>({compactNumber.format(reviewCount)} ulasan)</small>
      ) : null}
    </span>
  );
}
