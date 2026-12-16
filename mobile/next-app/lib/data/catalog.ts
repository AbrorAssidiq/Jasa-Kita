import "server-only";

import {
  createServerSupabaseClient,
  getSupabaseEnv,
} from "@/lib/supabase/server";

export type CatalogCategory = {
  id: string;
  name: string;
  slug: string;
  description: string | null;
};

export type CatalogService = {
  id: string;
  title: string;
  description: string | null;
  base_price: number;
  rating_average: number | null;
  review_count: number;
  provider: {
    id: string;
    display_name: string;
    business_name: string | null;
    location: string | null;
  };
  category: {
    name: string;
    slug: string;
  } | null;
};

export type CatalogResult =
  | { status: "unconfigured" }
  | { status: "error" }
  | {
      status: "ready";
      categories: CatalogCategory[];
      services: CatalogService[];
      totalServices: number;
      selectedCategory: string;
      categoryNotFound: boolean;
    };

export async function getCatalog(
  query: string,
  categorySlug: string,
): Promise<CatalogResult> {
  if (!getSupabaseEnv()) {
    return { status: "unconfigured" };
  }

  const supabase = await createServerSupabaseClient();
  const { data: categories, error: categoryError } = await supabase
    .from("categories")
    .select("id, name, slug, description")
    .order("name");

  if (categoryError) {
    console.error("Could not load catalog categories:", categoryError.message);
    return { status: "error" };
  }

  const categoryList = categories ?? [];
  const selectedCategory = categorySlug
    ? categoryList.find((category) => category.slug === categorySlug)
    : undefined;

  if (categorySlug && !selectedCategory) {
    return {
      status: "ready",
      categories: categoryList,
      services: [],
      totalServices: 0,
      selectedCategory: categorySlug,
      categoryNotFound: true,
    };
  }

  const { data, error: serviceError } = await supabase.rpc(
    "search_public_services",
    {
      p_search_term: query,
      p_category_slug: selectedCategory?.slug ?? null,
    },
  );
  if (serviceError) {
    console.error("Could not load catalog services:", serviceError.message);
    return { status: "error" };
  }

  const rows = data ?? [];
  const services: CatalogService[] = rows.map((row) => ({
    id: row.id,
    title: row.title,
    description: row.description,
    base_price: row.base_price,
    rating_average:
      row.rating_average === null || row.rating_average === undefined
        ? null
        : Number(row.rating_average),
    review_count: Number(row.review_count ?? 0),
    provider: {
      id: row.provider_id,
      display_name: row.display_name,
      business_name: row.business_name,
      location: row.provider_location,
    },
    category:
      row.category_name && row.category_slug
        ? { name: row.category_name, slug: row.category_slug }
        : null,
  }));

  return {
    status: "ready",
    categories: categoryList,
    services,
    totalServices: rows[0]?.total_count ?? 0,
    selectedCategory: categorySlug,
    categoryNotFound: false,
  };
}

export type ServiceResult =
  | { status: "unconfigured" }
  | { status: "error" }
  | { status: "not_found" }
  | { status: "ready"; service: CatalogService };

export async function getService(id: string): Promise<ServiceResult> {
  if (!getSupabaseEnv()) {
    return { status: "unconfigured" };
  }

  const supabase = await createServerSupabaseClient();
  const { data, error } = await supabase
    .from("services")
    .select(
      "id, title, description, base_price, provider:providers!inner(id, display_name, business_name, location), category:categories(name, slug)",
    )
    .eq("id", id)
    .eq("status", "active")
    .maybeSingle();

  if (error) {
    console.error("Could not load service details:", error.message);
    return { status: "error" };
  }
  if (!data) {
    return { status: "not_found" };
  }

  return {
    status: "ready",
    service: {
      ...data,
      rating_average: null,
      review_count: 0,
    },
  };
}
