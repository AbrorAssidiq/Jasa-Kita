"use server";

import { redirect } from "next/navigation";

import {
  createActionSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";
import type { FormActionState } from "@/lib/actions/form-state";

export async function registerCustomer(
  _previousState: FormActionState,
  formData: FormData,
): Promise<FormActionState> {
  if (!getSupabaseEnv()) {
    return {
      error: "Pendaftaran belum aktif. Hubungkan Supabase terlebih dahulu.",
      success: null,
    };
  }

  const fullName = String(formData.get("fullName") ?? "").trim();
  const email = String(formData.get("email") ?? "").trim().toLowerCase();
  const password = String(formData.get("password") ?? "");

  if (fullName.length < 1 || fullName.length > 120) {
    return {
      error: "Nama lengkap wajib diisi dan maksimal 120 karakter.",
      success: null,
    };
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    return { error: "Masukkan alamat email yang valid.", success: null };
  }
  if (password.length < 8 || password.length > 72) {
    return {
      error: "Kata sandi harus terdiri dari 8 sampai 72 karakter.",
      success: null,
    };
  }

  const supabase = await createActionSupabaseClient();
  const { data, error } = await supabase.auth.signUp({
    email,
    password,
    options: { data: { full_name: fullName } },
  });

  if (error) {
    console.error("Customer registration failed:", error.message);
    return {
      error: "Pendaftaran gagal. Periksa kembali data atau gunakan email lain.",
      success: null,
    };
  }

  if (data.session) {
    redirect("/pelanggan");
  }

  return {
    error: null,
    success:
      "Akun berhasil dibuat. Periksa email untuk menyelesaikan verifikasi sebelum masuk.",
  };
}

export async function signInCustomer(
  _previousState: FormActionState,
  formData: FormData,
): Promise<FormActionState> {
  if (!getSupabaseEnv()) {
    return {
      error: "Login belum aktif. Hubungkan Supabase terlebih dahulu.",
      success: null,
    };
  }

  const email = String(formData.get("email") ?? "").trim().toLowerCase();
  const password = String(formData.get("password") ?? "");
  const requestedPath = String(formData.get("redirectTo") ?? "");
  const redirectTo =
    requestedPath.startsWith("/") && !requestedPath.startsWith("//")
      ? requestedPath
      : "/pelanggan";

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) || password.length === 0) {
    return {
      error: "Masukkan email dan kata sandi yang valid.",
      success: null,
    };
  }

  const supabase = await createActionSupabaseClient();
  const { data, error } = await supabase.auth.signInWithPassword({
    email,
    password,
  });

  if (error) {
    return {
      error: "Email atau kata sandi belum cocok.",
      success: null,
    };
  }

  const { data: profile, error: profileError } = await supabase
    .from("profiles")
    .select("role")
    .eq("id", data.user.id)
    .maybeSingle();

  if (profileError || !profile || profile.role !== "customer") {
    if (profileError) {
      console.error("Could not verify customer role:", profileError.message);
    }
    await supabase.auth.signOut();
    return {
      error: "Akun ini tidak memiliki akses sebagai pelanggan.",
      success: null,
    };
  }

  redirect(redirectTo);
}

export async function signOutCustomer(): Promise<void> {
  if (!getSupabaseEnv()) {
    redirect("/");
  }

  const supabase = await createActionSupabaseClient();
  const { error } = await supabase.auth.signOut();
  if (error) {
    console.error("Customer sign-out failed:", error.message);
    throw new Error("Gagal keluar dari akun. Silakan coba kembali.");
  }

  redirect("/");
}
