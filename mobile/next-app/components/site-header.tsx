"use client";

import Image from "next/image";
import Link from "next/link";
import { useState } from "react";

type SiteRole = "guest" | "customer" | "provider";

const navigation: Record<SiteRole, { label: string; href: string }[]> = {
  guest: [
    { label: "Beranda", href: "/" },
    { label: "Kategori", href: "/layanan" },
    { label: "Profil Saya", href: "/profil" },
  ],
  customer: [
    { label: "Dashboard", href: "/pelanggan" },
    { label: "Pesanan", href: "/pelanggan/pesanan" },
    { label: "Chat", href: "/pelanggan/chat" },
    { label: "Profil", href: "/pelanggan/profil" },
  ],
  provider: [
    { label: "Beranda", href: "/provider" },
    { label: "Pesanan", href: "/provider/pesanan" },
    { label: "Layanan", href: "/provider/layanan" },
    { label: "Profil usaha", href: "/provider/pengaturan" },
    { label: "Pendapatan", href: "/provider/pendapatan" },
  ],
};

export function SiteHeader({
  role,
  active,
}: {
  role: SiteRole;
  active: string;
}) {
  const [menuOpen, setMenuOpen] = useState(false);

  return (
    <header className="topbar">
      <Link className="brand" href="/" aria-label="Jasa Kita - beranda">
        <Image
          className="brand-logo"
          src="/assets/img/logo.png"
          alt=""
          width={44}
          height={44}
          loading="eager"
        />
        <span>
          jasa<span className="brand-blue">kita</span>
          <small>layanan jadi lebih mudah</small>
        </span>
      </Link>
      <nav
        className={`main-nav${menuOpen ? " open" : ""}`}
        id="primary-navigation"
        aria-label="Navigasi utama"
      >
        {navigation[role].map((item) => (
          <Link
            className={active === item.label ? "active" : undefined}
            href={item.href}
            aria-current={active === item.label ? "page" : undefined}
            key={item.href}
            onClick={() => setMenuOpen(false)}
          >
            {item.label}
          </Link>
        ))}
      </nav>
      <div className="top-actions">
        <Link
          className="text-link"
          href={role === "provider" ? "/provider/masuk" : "/masuk"}
        >
          Masuk
        </Link>
        {role === "provider" ? (
          <span className="user-chip">Pratinjau</span>
        ) : (
          <Link className="btn btn-primary btn-sm" href="/daftar">
            Daftar
          </Link>
        )}
      </div>
      <button
        className="mobile-menu"
        type="button"
        aria-label={menuOpen ? "Tutup navigasi" : "Buka navigasi"}
        aria-controls="primary-navigation"
        aria-expanded={menuOpen}
        onClick={() => setMenuOpen((isOpen) => !isOpen)}
      >
        ☰
      </button>
    </header>
  );
}
