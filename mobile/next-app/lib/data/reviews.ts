import "server-only";

import {
  createServerSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";

export type PublicReview = {
  id: string;
  provider_name: string;
  reviewer_name: string;
  rating: number;
  comment: string;
  created_at: string;
};

export type PublicReviewResult =
  | { status: "unconfigured" | "error"; reviews: PublicReview[] }
  | { status: "ready"; reviews: PublicReview[] };

export async function getPublicReviews(
  limit = 3,
): Promise<PublicReviewResult> {
  if (!getSupabaseEnv()) {
    return { status: "unconfigured", reviews: [] };
  }

  const supabase = await createServerSupabaseClient();
  const { data, error } = await supabase.rpc("list_public_reviews", {
    p_limit: limit,
  });

  if (error) {
    console.error("Could not load public reviews:", error.message);
    return { status: "error", reviews: [] };
  }

  return { status: "ready", reviews: data ?? [] };
}
