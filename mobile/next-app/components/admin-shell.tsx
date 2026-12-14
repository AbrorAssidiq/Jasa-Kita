"use client";

import Image from "next/image";
import Link from "next/link";
import { useState } from "react";

import { BodyTheme } from "@/components/body-theme";

const navigation = [
  { label: "Dashboard", href: "/admin", icon: "M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z" },
  { label: "Data Pesanan", href: "/admin/pesanan", icon: "M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z M9 8h6 M9 11h6" },
  { label: "Data Pelanggan", href: "/admin/pelanggan", icon: "M9 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z M3 21a6 6 0 0 1 12 0 M17 4a3 3 0 0 1 0 6 M18 14a5 5 0 0 1 3 5" },
  { label: "Data Provider", href: "/admin/provider", icon: "M3 7h18v14H3z M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2 M3 12h18" },
  { label: "Layanan Jasa", href: "/admin/layanan", icon: "M4 4h16v16H4z M8 8h8 M8 12h8 M8 16h5" },
  { label: "Transaksi", href: "/admin/pembayaran", icon: "M3 6h18v13H3z M3 10h18 M7 15h4" },
  { label: "Pembatalan", href: "/admin/refund", icon: "M4 4v6h6 M5 10a8 8 0 1 1-1 5" },
  { label: "Pengaduan", href: "/admin/pesan-masuk", icon: "M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 8.5-8.5h.5a8.5 8.5 0 0 1 8 8z" },
  { label: "Rating & Ulasan", href: "/admin/ulasan", icon: "m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z" },
  { label: "Laporan", href: "/admin/laporan", icon: "M4 19V9m5 10V5m5 14v-7m5 7V3M2 21h20" },
  { label: "Pengaturan", href: "/admin/pengaturan", icon: "M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.6 2.8-.2-.1a1.7 1.7 0 0 0-1.9.3l-.1.1h-3.2l-.1-.2a1.7 1.7 0 0 0-1.6-1l-.2.1-2.8-1.6.1-.2a1.7 1.7 0 0 0-.3-1.9l-.1-.1v-3.2l.2-.1a1.7 1.7 0 0 0 1-1.6l-.1-.2 1.6-2.8.2.1a1.7 1.7 0 0 0 1.9-.3l.1-.1h3.2l.1.2a1.7 1.7 0 0 0 1.6 1l.2-.1 2.8 1.6-.1.2a1.7 1.7 0 0 0 .3 1.9l.1.1z" },
];

export function AdminShell({
  children,
  activeOverride,
}: {
  children: React.ReactNode;
  activeOverride?: string;
}) {
  const [menuOpen, setMenuOpen] = useState(false);

  return (
    <>
      <BodyTheme
        role="admin"
        pageClass="admin-panel"
        hideChrome
        mobileOnly={false}
        additionalBodyClass={menuOpen ? "admin-sidebar-open" : ""}
      />
      <a className="skip-link" href="#main-content">Lewati ke konten</a>
      <header className="admin-topbar">
        <button
          className="admin-menu-toggle"
          type="button"
          aria-label={menuOpen ? "Tutup navigasi" : "Buka navigasi"}
          aria-controls="admin-navigation"
          aria-expanded={menuOpen}
          onClick={() => setMenuOpen((open) => !open)}
        >
          <span /><span /><span />
        </button>
        <Link className="admin-brand" href="/admin" aria-label="Jasa Kita Admin">
          <Image src="/assets/img/logo.png" alt="" width={38} height={38} />
          <span>Jasa Kita<small>ADMINISTRATOR</small></span>
        </Link>
        <div className="admin-header-actions">
          <span className="admin-role-pill">Pratinjau</span>
          <span className="admin-user-name">Administrator</span>
          <Link className="admin-logout" href="/admin/masuk">Masuk Admin</Link>
        </div>
      </header>
      <aside className="admin-sidebar" id="admin-navigation" aria-label="Menu Admin">
        <p className="admin-sidebar-heading">Menu utama</p>
        <nav className="admin-sidebar-nav">
          {navigation.map((item) => {
            const active = item.label === (activeOverride ?? "Dashboard");
            return (
              <Link
                className={active ? "active" : undefined}
                href={item.href}
                aria-current={active ? "page" : undefined}
                key={item.href}
                onClick={() => setMenuOpen(false)}
              >
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d={item.icon} /></svg>
                <span>{item.label}</span>
              </Link>
            );
          })}
        </nav>
        <div className="admin-sidebar-footer">
          <span className="admin-sidebar-footer-mark">JK</span>
          <span>Jasa Kita<small>Admin Panel</small></span>
        </div>
      </aside>
      <button
        className="admin-sidebar-backdrop"
        type="button"
        aria-label="Tutup navigasi Admin"
        onClick={() => setMenuOpen(false)}
      />
      <div className="admin-main">
        <main className="page-shell" id="main-content">{children}</main>
        <footer className="footer">
          <span>© Jasa Kita</span>
          <span>Panel administrasi · Pratinjau antarmuka</span>
        </footer>
      </div>
    </>
  );
}
