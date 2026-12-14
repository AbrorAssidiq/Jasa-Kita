"use server";

import { revalidatePath } from "next/cache";

import {
  createActionSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";
import type { FormActionState } from "@/lib/actions/form-state";

export async function updateCustomerProfile(
  _previousState: FormActionState,
  formData: FormData,
): Promise<FormActionState> {
  if (!getSupabaseEnv()) {
    return {
      error: "Profil belum dapat disimpan. Hubungkan Supabase terlebih dahulu.",
      success: null,
    };
  }

  const fullName = String(formData.get("fullName") ?? "").trim();
  const phone = String(formData.get("phone") ?? "").trim();
  const location = String(formData.get("location") ?? "").trim();

  if (fullName.length < 1 || fullName.length > 120) {
    return {
      error: "Nama lengkap wajib diisi dan maksimal 120 karakter.",
      success: null,
    };
  }
  if (phone.length > 30 || location.length > 120) {
    return {
      error: "Nomor telepon maksimal 30 karakter dan lokasi maksimal 120 karakter.",
      success: null,
    };
  }

  const supabase = await createActionSupabaseClient();
  const {
    data: { user },
    error: userError,
  } = await supabase.auth.getUser();

  if (userError) {
    console.error("Could not verify profile session:", userError.message);
    return {
      error: "Sesi akun tidak dapat diverifikasi. Silakan masuk kembali.",
      success: null,
    };
  }
  if (!user) {
    return {
      error: "Sesi akun telah berakhir. Silakan masuk kembali.",
      success: null,
    };
  }

  const { error } = await supabase
    .from("profiles")
    .update({
      full_name: fullName,
      phone: phone || null,
      location: location || null,
    })
    .eq("id", user.id);

  if (error) {
    console.error("Customer profile update failed:", error.message);
    return {
      error: "Profil gagal diperbarui. Periksa koneksi dan coba kembali.",
      success: null,
    };
  }

  revalidatePath("/pelanggan");
  revalidatePath("/pelanggan/profil");
  revalidatePath("/pelanggan/profil/edit");
  return { error: null, success: "Profil berhasil diperbarui." };
}
