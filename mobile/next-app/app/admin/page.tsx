import { AdminDashboard } from "@/components/admin-preview-page";
import { AdminShell } from "@/components/admin-shell";

export default function AdminHomePage() {
  return <AdminShell activeOverride="Dashboard"><AdminDashboard /></AdminShell>;
}
