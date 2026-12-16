import type { PublicReview } from "@/lib/data/reviews";

export type PreviewProvider = {
  id: string;
  name: string;
  category: string;
  categorySlug: string;
  service: string;
  location: string;
  price: number;
  rating: number;
  reviewCount: number;
};

/**
 * Preview providers used only when Supabase is not configured.
 * They are always labelled "Contoh" in the UI so they are never mistaken
 * for live provider data.
 */
export const previewTopProviders: PreviewProvider[] = [
  {
    id: "contoh-jaya-teknik",
    name: "Jaya Teknik",
    category: "Rumah & Bangunan",
    categorySlug: "rumah-bangunan",
    service: "Servis AC & perbaikan listrik",
    location: "Jakarta Selatan",
    price: 75000,
    rating: 4.8,
    reviewCount: 1240,
  },
  {
    id: "contoh-pipa-sejahtera",
    name: "Pipa Sejahtera",
    category: "Rumah & Bangunan",
    categorySlug: "rumah-bangunan",
    service: "Perbaikan pipa bocor & saluran air",
    location: "Jakarta Timur",
    price: 90000,
    rating: 4.7,
    reviewCount: 480,
  },
  {
    id: "contoh-atap-aman",
    name: "Atap Aman",
    category: "Rumah & Bangunan",
    categorySlug: "rumah-bangunan",
    service: "Perbaikan atap bocor & genteng",
    location: "Bogor",
    price: 200000,
    rating: 4.6,
    reviewCount: 210,
  },
  {
    id: "contoh-berkah-service",
    name: "Berkah Service",
    category: "Kendaraan",
    categorySlug: "kendaraan",
    service: "Servis mobil panggilan",
    location: "Depok",
    price: 150000,
    rating: 4.7,
    reviewCount: 980,
  },
  {
    id: "contoh-bersih-ceria",
    name: "Bersih Ceria",
    category: "Kebersihan",
    categorySlug: "kebersihan",
    service: "Bersih rumah menyeluruh",
    location: "Tangerang",
    price: 120000,
    rating: 4.6,
    reviewCount: 640,
  },
  {
    id: "contoh-dapur-nusa",
    name: "Dapur Nusa",
    category: "Makanan & Katering",
    categorySlug: "makanan-katering",
    service: "Katering harian",
    location: "Bekasi",
    price: 45000,
    rating: 4.5,
    reviewCount: 320,
  },
];

/**
 * Preview testimonials used only when Supabase is not configured.
 * The section shows a "Contoh" label and an explanatory note.
 */
export const previewReviews: PublicReview[] = [
  {
    id: "contoh-ulasan-1",
    provider_name: "Jaya Teknik",
    reviewer_name: "Rina",
    rating: 5,
    comment:
      "Teknisi datang tepat waktu dan menjelaskan pekerjaan dengan jelas. Rumah kembali nyaman dipakai.",
    created_at: "2026-05-18T09:00:00.000Z",
  },
  {
    id: "contoh-ulasan-2",
    provider_name: "Bersih Ceria",
    reviewer_name: "Bagas",
    rating: 5,
    comment:
      "Rumah jadi bersih menyeluruh tanpa saya harus repot menyiapkan alat sendiri.",
    created_at: "2026-05-11T13:30:00.000Z",
  },
  {
    id: "contoh-ulasan-3",
    provider_name: "Dapur Nusa",
    reviewer_name: "Sari",
    rating: 4,
    comment:
      "Pesanan katering datang rapi dan sesuai jadwal. Cocok untuk acara keluarga.",
    created_at: "2026-04-29T08:15:00.000Z",
  },
];
