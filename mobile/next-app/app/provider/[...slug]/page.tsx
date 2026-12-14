import { connection } from "next/server";

import { ProviderPreviewPage } from "@/components/provider-preview-page";

export const instant = false;

type ProviderRouteProps = {
  params: Promise<{ slug: string[] }>;
};

export default async function ProviderRoutePage({ params }: ProviderRouteProps) {
  await connection();
  const { slug } = await params;
  return <ProviderPreviewPage slug={slug} />;
}
