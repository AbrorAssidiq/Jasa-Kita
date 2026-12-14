import Link from "next/link";
import type { ReactNode } from "react";
import { BodyTheme } from "@/components/body-theme";
import { SiteFooter } from "@/components/site-footer";
import { SiteHeader } from "@/components/site-header";

type SiteRole = "guest" | "customer" | "provider";
type NavigationItem = {
  label: string;
  href: string;
  icon: "home" | "categories" | "orders" | "chat" | "profile" | "services" | "income";
};

const bottomNavigation: Record<SiteRole, NavigationItem[]> = {
  guest: [
    { label: "Beranda", href: "/", icon: "home" },
    { label: "Kategori", href: "/layanan", icon: "categories" },
    { label: "Profil Saya", href: "/profil", icon: "profile" },
  ],
  customer: [
    { label: "Beranda", href: "/pelanggan", icon: "home" },
    { label: "Kategori", href: "/layanan", icon: "categories" },
    { label: "Pesanan", href: "/pelanggan/pesanan", icon: "orders" },
    { label: "Chat", href: "/pelanggan/chat", icon: "chat" },
    { label: "Profil", href: "/pelanggan/profil", icon: "profile" },
  ],
  provider: [
    { label: "Beranda", href: "/provider", icon: "home" },
    { label: "Pesanan", href: "/provider/pesanan", icon: "orders" },
    { label: "Layanan", href: "/provider/layanan", icon: "services" },
    { label: "Pendapatan", href: "/provider/pendapatan", icon: "income" },
    { label: "Profil", href: "/provider/pengaturan", icon: "profile" },
  ],
};

const navigationIcons: Record<NavigationItem["icon"], string> = {
  home: "m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z",
  categories:
    "M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z",
  orders: "M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z M9 8h6 M9 11h6",
  chat: "M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z",
  profile: "M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M5 21a7 7 0 0 1 14 0",
  services: "M3 4h18v16H3z M8 4V2m8 2V2M3 9h18m-13 4h3m-3 3h7",
  income: "M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6",
};

function MobileBottomNavigation({
  role,
  active,
}: {
  role: SiteRole;
  active: string;
}) {
  return (
    <nav className="mobile-bottom-nav" aria-label="Navigasi utama">
      {bottomNavigation[role].map((item) => (
        <Link
          className={active === item.label ? "active" : undefined}
          href={item.href}
          aria-current={active === item.label ? "page" : undefined}
          key={item.href}
        >
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path d={navigationIcons[item.icon]} />
          </svg>
          <span>{item.label}</span>
        </Link>
      ))}
    </nav>
  );
}

export function PageFrame({
  role,
  pageClass,
  active,
  children,
  hideChrome = false,
}: {
  role: SiteRole;
  pageClass: string;
  active: string;
  children: ReactNode;
  hideChrome?: boolean;
}) {
  return (
    <>
      <BodyTheme role={role} pageClass={pageClass} hideChrome={hideChrome} />
      <a className="skip-link" href="#main-content">
        Lewati ke konten
      </a>
      {!hideChrome ? <SiteHeader role={role} active={active} /> : null}
      <main className="page-shell" id="main-content">
        {children}
      </main>
      {!hideChrome ? <SiteFooter /> : null}
      {!hideChrome ? (
        <MobileBottomNavigation role={role} active={active} />
      ) : null}
    </>
  );
}
