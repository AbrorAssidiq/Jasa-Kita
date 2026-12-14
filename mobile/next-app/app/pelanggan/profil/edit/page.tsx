import { connection } from "next/server";

import { CustomerGate } from "@/components/customer-gate";
import { PageFrame } from "@/components/page-frame";
import { ProfileForm } from "@/components/profile-form";
import { getCustomerContext } from "@/lib/data/customer";

export const instant = false;

export default async function EditCustomerProfilePage() {
  await connection();
  const customer = await getCustomerContext();

  if (customer.status !== "ready") {
    return (
      <PageFrame
        role="customer"
        pageClass="customer-profile-edit-page"
        active="Profil"
      >
        <section className="section-heading">
          <span className="eyebrow">PENGATURAN AKUN</span>
          <h1>Edit profil</h1>
          <p>Perbarui nama, nomor telepon, dan lokasi Anda.</p>
        </section>
        {customer.status === "unconfigured" ? (
          <div className="notice" role="status">
            Edit profil akan aktif setelah Supabase dikonfigurasi.
          </div>
        ) : (
          <CustomerGate status={customer.status} />
        )}
      </PageFrame>
    );
  }

  return (
    <PageFrame
      role="customer"
      pageClass="customer-profile-edit-page"
      active="Profil"
    >
      <section className="section-heading">
        <span className="eyebrow">PENGATURAN AKUN</span>
        <h1>Edit profil</h1>
        <p>Perbarui nama, nomor telepon, dan lokasi Anda.</p>
      </section>
      <section className="profile-card profile-edit" aria-label="Formulir edit profil">
        <ProfileForm
          fullName={customer.profile.full_name}
          email={customer.user.email ?? ""}
          phone={customer.profile.phone ?? ""}
          location={customer.profile.location ?? ""}
        />
      </section>
    </PageFrame>
  );
}
