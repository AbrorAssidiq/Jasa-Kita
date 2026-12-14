import "server-only";

import { createServerClient as createSupabaseServerClient } from "@supabase/ssr";
import { cookies } from "next/headers";
import type { SupabaseClient } from "@supabase/supabase-js";

import type { Database } from "./database.types";

export type AppSupabaseClient = SupabaseClient<Database>;

export function getSupabaseEnv() {
  const url = process.env.NEXT_PUBLIC_SUPABASE_URL;
  const key =
    process.env.NEXT_PUBLIC_SUPABASE_PUBLISHABLE_KEY ||
    process.env.NEXT_PUBLIC_SUPABASE_ANON_KEY;

  if (!url || !key) {
    return null;
  }

  return { url, key };
}

export async function createServerSupabaseClient(): Promise<AppSupabaseClient> {
  const config = getSupabaseEnv();
  if (!config) {
    throw new Error("Supabase is not configured.");
  }

  const cookieStore = await cookies();
  return createSupabaseServerClient<Database>(config.url, config.key, {
    cookies: {
      getAll: () => cookieStore.getAll(),
    },
  });
}

export async function createActionSupabaseClient(): Promise<AppSupabaseClient> {
  const config = getSupabaseEnv();
  if (!config) {
    throw new Error("Supabase is not configured.");
  }

  const cookieStore = await cookies();
  return createSupabaseServerClient<Database>(config.url, config.key, {
    cookies: {
      getAll: () => cookieStore.getAll(),
      setAll: (cookiesToSet) => {
        cookiesToSet.forEach(({ name, value, options }) => {
          cookieStore.set(name, value, options);
        });
      },
    },
  });
}
