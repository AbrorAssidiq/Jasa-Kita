import Link from "next/link";
import type { CatalogCategory } from "@/lib/data/catalog";

const categoryHrefs: Record<string, string> = {
  "rumah-bangunan": "/kategori/rumah-bangunan",
};

const categoryPaths: Record<string, string> = {
  "rumah-bangunan":
    "m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z",
  kebersihan: "m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z",
  teknologi: "M4 5h16v12H4z M8 21h8 M12 17v4",
  kendaraan:
    "M5 11l2-5h10l2 5 2 2v5h-3v-2H6v2H3v-5z M5 11h14 M7.5 15h.01 M16.5 15h.01",
  "acara-hiburan": "M12 3v18 M3 12h18 M5.6 5.6l12.8 12.8 M18.4 5.6 5.6 18.4",
  "kecantikan-perawatan-diri":
    "M12 20a8 8 0 1 0 0-16 8 8 0 0 0 0 16z M8 14s1.5 2 4 2 4-2 4-2 M9 9h.01 M15 9h.01",
  "kesehatan-kebugaran":
    "M20.8 8.6c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10A4.6 4.6 0 0 1 12 6.1a4.6 4.6 0 0 1 8.8 2.5z",
  "pendidikan-kursus":
    "M3 5.5A2.5 2.5 0 0 1 5.5 3H12v18H5.5A2.5 2.5 0 0 0 3 23z M21 5.5A2.5 2.5 0 0 0 18.5 3H12v18h6.5a2.5 2.5 0 0 1 2.5 2z",
  "makanan-katering": "M4 11h16l-2 9H6z M7 7V4 M12 7V3 M17 7V4",
  "pindahan-logistik":
    "M3 7h11v11H3z M14 11h4l3 3v4h-7z M7 19a2 2 0 1 0 0 .01 M18 19a2 2 0 1 0 0 .01",
};

export function CategoryGrid({
  categories,
}: {
  categories: CatalogCategory[];
}) {
  return (
    <div className="home-categories">
      {categories.map((category) => (
        <Link
          className="home-category"
          href={
            categoryHrefs[category.slug] ??
            `/layanan?category=${encodeURIComponent(category.slug)}`
          }
          key={category.id}
        >
          <span className="home-category-icon">
            <svg
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              strokeWidth="1.8"
              strokeLinecap="round"
              strokeLinejoin="round"
              aria-hidden="true"
            >
              <path
                d={
                  categoryPaths[category.slug] ??
                  "M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18z M16 8l-2.5 5.5L8 16l2.5-5.5z"
                }
              />
            </svg>
          </span>
          <span>{category.name}</span>
        </Link>
      ))}
    </div>
  );
}
