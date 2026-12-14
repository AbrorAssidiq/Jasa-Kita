"use server";

import { redirect } from "next/navigation";

import {
  createActionSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";
import type { FormActionState } from "@/lib/actions/form-state";

export async function createCustomerOrder(
  serviceId: string,
  _previousState: FormActionState,
  formData: FormData,
): Promise<FormActionState> {
  if (!getSupabaseEnv()) {
    return {
      error: "Pemesanan belum aktif. Hubungkan Supabase terlebih dahulu.",
      success: null,
    };
  }
  if (!/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i.test(serviceId)) {
    return { error: "Layanan yang dipilih tidak valid.", success: null };
  }

  const description = String(formData.get("description") ?? "").trim();
  const serviceLocation = String(formData.get("serviceLocation") ?? "").trim();
  const scheduledFor = String(formData.get("scheduledFor") ?? "").trim();

  if (description.length < 10 || description.length > 1000) {
    return {
      error: "Jelaskan kebutuhan dalam 10 sampai 1.000 karakter.",
      success: null,
    };
  }
  if (serviceLocation.length < 1 || serviceLocation.length > 200) {
    return {
      error: "Lokasi pekerjaan wajib diisi (maksimal 200 karakter).",
      success: null,
    };
  }

  let validScheduledFor: string | null = null;
  if (scheduledFor) {
    const date = new Date(`${scheduledFor}T00:00:00.000Z`);
    const today = new Date().toISOString().slice(0, 10);
    if (
      Number.isNaN(date.getTime()) ||
      date.toISOString().slice(0, 10) !== scheduledFor ||
      scheduledFor < today
    ) {
      return {
        error: "Pilih tanggal hari ini atau tanggal yang akan datang.",
        success: null,
      };
    }
    validScheduledFor = scheduledFor;
  }

  const supabase = await createActionSupabaseClient();
  const {
    data: { user },
    error: userError,
  } = await supabase.auth.getUser();
  if (userError) {
    console.error("Could not verify order session:", userError.message);
    return {
      error: "Sesi akun tidak dapat diverifikasi. Silakan masuk kembali.",
      success: null,
    };
  }
  if (!user) {
    return {
      error: "Masuk sebagai pelanggan sebelum membuat pesanan.",
      success: null,
    };
  }

  const { data: profile, error: profileError } = await supabase
    .from("profiles")
    .select("role")
    .eq("id", user.id)
    .maybeSingle();
  if (profileError || profile?.role !== "customer") {
    if (profileError) {
      console.error("Could not verify order customer role:", profileError.message);
    }
    return {
      error: "Akun ini tidak memiliki akses untuk membuat pesanan pelanggan.",
      success: null,
    };
  }

  const { data: service, error: serviceError } = await supabase
    .from("services")
    .select("id, provider_id, base_price")
    .eq("id", serviceId)
    .eq("status", "active")
    .maybeSingle();

  if (serviceError) {
    console.error("Could not verify selected service:", serviceError.message);
    return {
      error: "Informasi layanan gagal dimuat. Coba kembali.",
      success: null,
    };
  }
  if (!service) {
    return {
      error: "Layanan ini sudah tidak tersedia untuk dipesan.",
      success: null,
    };
  }

  const { data: order, error: orderError } = await supabase
    .from("orders")
    .insert({
      customer_id: user.id,
      provider_id: service.provider_id,
      service_id: service.id,
      description,
      service_location: serviceLocation,
      scheduled_for: validScheduledFor,
      total: service.base_price,
    })
    .select("id")
    .single();

  if (orderError) {
    console.error("Customer order creation failed:", orderError.message);
    return {
      error: "Pesanan gagal dibuat. Periksa kembali layanan dan data yang diisi.",
      success: null,
    };
  }

  redirect(`/pelanggan/pesanan?baru=${encodeURIComponent(order.id)}`);
}
