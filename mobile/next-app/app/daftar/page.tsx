import { connection } from "next/server";
import { redirect } from "next/navigation";

import { AuthForm } from "@/components/auth-form";
import { AuthShell } from "@/components/auth-shell";
import { PageFrame } from "@/components/page-frame";
import {
  createServerSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";

export const instant = false;

export default async function RegisterPage() {
  await connection();
  const config = getSupabaseEnv();
  if (config) {
    const supabase = await createServerSupabaseClient();
    const {
      data: { user },
      error,
    } = await supabase.auth.getUser();
    if (error) {
      console.error("Could not verify existing registration session:", error.message);
    }
    if (user) {
      redirect("/pelanggan");
    }
  }

  return (
    <PageFrame role="guest" pageClass="login-page" active="" hideChrome>
      <AuthShell mode="register">
        <AuthForm
          mode="register"
          disabled={!config}
          disabledReason={
            config
              ? undefined
              : "Pendaftaran belum aktif. Form ini bisa digunakan setelah Supabase dikonfigurasi."
          }
        />
      </AuthShell>
    </PageFrame>
  );
}
