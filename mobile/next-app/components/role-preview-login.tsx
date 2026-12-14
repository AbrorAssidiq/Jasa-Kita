import Link from "next/link";

import { AuthShell } from "@/components/auth-shell";
import { PageFrame } from "@/components/page-frame";

const actorLinks = [
  { label: "Pelanggan", href: "/masuk" },
  { label: "Provider", href: "/provider/masuk" },
  { label: "Admin", href: "/admin/masuk" },
];

export function RolePreviewLogin({ role }: { role: "Provider" | "Admin" }) {
  const provider = role === "Provider";
  return (
    <PageFrame role="guest" pageClass="login-page" active="" hideChrome>
      <AuthShell
        mode="sign-in"
        accountType={role}
        title={`Masuk sebagai ${role}`}
        description={`Halaman masuk ${role} ini merupakan pratinjau. Autentikasi akan diaktifkan setelah sistem akun disiapkan.`}
        actorLinks={actorLinks}
      >
        <form className="login-form">
          <p className="notice" role="status">
            Login {role} belum aktif. Tidak ada akun contoh atau data autentikasi yang digunakan.
          </p>
          <div className="field">
            <label htmlFor={`${role}-email`}>Email</label>
            <input id={`${role}-email`} type="email" autoComplete="email" disabled />
          </div>
          <div className="field">
            <label htmlFor={`${role}-password`}>Kata sandi</label>
            <input
              id={`${role}-password`}
              type="password"
              autoComplete="current-password"
              disabled
            />
          </div>
          <button className="btn btn-primary login-submit" type="button" disabled>
            Login belum aktif
          </button>
          <p className="login-register">
            <Link href={provider ? "/provider" : "/admin"}>
              Kembali ke pratinjau {role}
            </Link>
          </p>
        </form>
      </AuthShell>
    </PageFrame>
  );
}
