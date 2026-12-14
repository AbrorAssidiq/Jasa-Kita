import "server-only";

import type { User } from "@supabase/supabase-js";

import {
  createServerSupabaseClient,
  getSupabaseEnv,
  type AppSupabaseClient,
} from "@/lib/supabase/server";

export type CustomerProfile = {
  id: string;
  full_name: string;
  phone: string | null;
  location: string | null;
  role: "customer";
  created_at: string;
};

export type CustomerContext =
  | { status: "unconfigured" }
  | { status: "unauthenticated" }
  | { status: "wrong_role" }
  | { status: "error" }
  | {
      status: "ready";
      client: AppSupabaseClient;
      user: User;
      profile: CustomerProfile;
    };

export async function getCustomerContext(): Promise<CustomerContext> {
  if (!getSupabaseEnv()) {
    return { status: "unconfigured" };
  }

  const client = await createServerSupabaseClient();
  const {
    data: { user },
    error: userError,
  } = await client.auth.getUser();

  if (userError) {
    console.error("Could not verify customer session:", userError.message);
    return { status: "error" };
  }
  if (!user) {
    return { status: "unauthenticated" };
  }

  const { data: profile, error: profileError } = await client
    .from("profiles")
    .select("id, full_name, phone, location, role, created_at")
    .eq("id", user.id)
    .maybeSingle();

  if (profileError) {
    console.error("Could not load customer profile:", profileError.message);
    return { status: "error" };
  }
  if (!profile || profile.role !== "customer") {
    return { status: "wrong_role" };
  }

  return {
    status: "ready",
    client,
    user,
    profile: {
      ...profile,
      role: "customer",
    },
  };
}

export type CustomerOrder = {
  id: string;
  service_title: string;
  provider_name: string;
  provider_location: string | null;
  category_name: string | null;
  status:
    | "waiting_provider"
    | "accepted"
    | "in_progress"
    | "completed"
    | "cancelled";
  total: number;
  created_at: string;
};

export async function getCustomerOrders(
  client: AppSupabaseClient,
  customerId: string,
): Promise<CustomerOrder[] | null> {
  const { data, error } = await client
    .from("orders")
    .select(
      "id, service_title, provider_name, provider_location, category_name, status, total, created_at",
    )
    .eq("customer_id", customerId)
    .order("created_at", { ascending: false })
    .limit(50);

  if (error) {
    console.error("Could not load customer orders:", error.message);
    return null;
  }

  return data;
}
