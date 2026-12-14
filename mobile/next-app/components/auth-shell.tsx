import Image from "next/image";
import Link from "next/link";

export function AuthShell({
  mode,
  children,
  accountType = "Pelanggan",
  title,
  description,
  actorLinks,
}: {
  mode: "sign-in" | "register";
  children: React.ReactNode;
  accountType?: string;
  title?: string;
  description?: string;
  actorLinks?: { label: string; href: string }[];
}) {
  const registering = mode === "register";

  return (
    <div className="login-layout">
      <Link className="login-brand-bar" href="/" aria-label="Jasa Kita - beranda">
        <Image
          className="login-brand-logo"
          src="/assets/img/logo.png"
          alt="Logo Jasa Kita"
          width={48}
          height={48}
        />
        <span className="login-brand-name" aria-hidden="true">
          <span>JASA</span>
          <span>KITA</span>
        </span>
      </Link>
      <div className="login-illustration" aria-hidden="true">
        <Image
          src="/assets/img/hero-transparent.png"
          alt=""
          width={280}
          height={187}
          loading="eager"
        />
      </div>
      <div className="login-visual">
        <Link className="login-logo" href="/" aria-label="Jasa Kita - beranda">
          <Image
            src="/assets/img/logo.png"
            alt=""
            width={96}
            height={96}
          />
        </Link>
        <p className="login-visual-copy">
          Temukan tenaga ahli yang tepat untuk setiap kebutuhan.
        </p>
      </div>
      <section className="login-card">
        {actorLinks ? (
          <nav className="login-role-links" aria-label="Pilih jenis akun">
            {actorLinks.map((link) => {
              const active =
                link.label.toLowerCase() === accountType.toLowerCase();
              return (
                <Link
                  className={active ? "active" : undefined}
                  href={link.href}
                  aria-current={active ? "page" : undefined}
                  key={link.href}
                >
                  {link.label}
                </Link>
              );
            })}
          </nav>
        ) : (
          <nav className="auth-switch" aria-label="Pilih halaman autentikasi">
            <Link href="/masuk" aria-current={!registering ? "page" : undefined}>
              Masuk
            </Link>
            <Link href="/daftar" aria-current={registering ? "page" : undefined}>
              Daftar akun
            </Link>
          </nav>
        )}
        <p className="login-eyebrow">AKUN {accountType.toLocaleUpperCase("id-ID")}</p>
        <h1>{title ?? (registering ? "Buat akun Jasa Kita" : "Selamat datang kembali")}</h1>
        <p className="login-description">{description ?? (
          registering
            ? "Daftar untuk memesan layanan, memperbarui profil, dan memantau pesanan Anda."
            : "Masuk untuk melihat profil, memesan layanan, dan memantau pesanan Anda."
        )}</p>
        {children}
      </section>
    </div>
  );
}
