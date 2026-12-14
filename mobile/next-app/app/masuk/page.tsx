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

type SignInPageProps = {
  searchParams: Promise<{ next?: string }>;
};

export default async function SignInPage({
  searchParams,
}: SignInPageProps) {
  await connection();
  const params = await searchParams;
  const requestedPath =
    typeof params.next === "string" &&
    params.next.startsWith("/") &&
    !params.next.startsWith("//")
      ? params.next
      : "/pelanggan";
  const config = getSupabaseEnv();

  if (config) {
    const supabase = await createServerSupabaseClient();
    const {
      data: { user },
      error,
    } = await supabase.auth.getUser();
    if (error) {
      console.error("Could not verify existing sign-in session:", error.message);
    }
    if (user) {
      redirect("/pelanggan");
    }
  }

  return (
    <PageFrame
      role="guest"
      pageClass="login-page"
      active=""
      hideChrome
    >
      <AuthShell mode="sign-in">
        <AuthForm
          mode="sign-in"
          redirectTo={requestedPath}
          disabled={!config}
          disabledReason={
            config
              ? undefined
              : "Login belum aktif. Form ini bisa dicoba setelah Supabase dikonfigurasi."
          }
        />
      </AuthShell>
    </PageFrame>
  );
}
