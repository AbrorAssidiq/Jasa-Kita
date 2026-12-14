import type { Metadata } from "next";
import "./globals.css";

export const metadata: Metadata = {
  title: "Jasa Kita | Temukan layanan yang tepat",
  description:
    "Jasa Kita mempertemukan pelanggan dengan penyedia jasa untuk kebutuhan rumah dan keseharian.",
};

export default function RootLayout({ children }: LayoutProps<"/">) {
  return (
    <html lang="id">
      <body className="mobile-only has-mobile-bottom-nav" data-role="guest">
        {children}
      </body>
    </html>
  );
}
