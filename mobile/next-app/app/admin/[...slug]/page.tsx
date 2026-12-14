import { connection } from "next/server";

import { AdminDashboard, AdminModulePage, getAdminPageActive } from "@/components/admin-preview-page";
import { AdminShell } from "@/components/admin-shell";

export const instant = false;

type AdminRouteProps = {
  params: Promise<{ slug: string[] }>;
  searchParams: Promise<{ role?: string }>;
};

export default async function AdminRoutePage({
  params,
  searchParams,
}: AdminRouteProps) {
  await connection();
  const [{ slug }, query] = await Promise.all([params, searchParams]);
  if (slug.length === 1 && slug[0] === "dashboard") {
    return <AdminShell activeOverride="Dashboard"><AdminDashboard /></AdminShell>;
  }
  const providerMode = slug[0] === "pengguna" && query.role === "provider";
  return (
    <AdminShell activeOverride={providerMode ? "Data Provider" : getAdminPageActive(slug)}>
      <AdminModulePage slug={slug} providerMode={providerMode} />
    </AdminShell>
  );
}
