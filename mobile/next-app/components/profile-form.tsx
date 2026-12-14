"use client";

import { useActionState } from "react";

import { updateCustomerProfile } from "@/lib/actions/customer";
import { initialFormActionState } from "@/lib/actions/form-state";

export function ProfileForm({
  fullName,
  email,
  phone,
  location,
}: {
  fullName: string;
  email: string;
  phone: string;
  location: string;
}) {
  const [state, formAction, pending] = useActionState(
    updateCustomerProfile,
    initialFormActionState,
  );

  return (
    <form className="profile-edit-form" action={formAction}>
      <div className="field">
        <label htmlFor="fullName">Nama lengkap</label>
        <input
          id="fullName"
          name="fullName"
          autoComplete="name"
          maxLength={120}
          defaultValue={fullName}
          required
        />
      </div>
      <div className="field">
        <label htmlFor="email">Email</label>
        <input id="email" type="email" value={email} readOnly />
        <small>Email digunakan untuk masuk dan belum dapat diubah di sini.</small>
      </div>
      <div className="field">
        <label htmlFor="phone">Nomor telepon</label>
        <input
          id="phone"
          name="phone"
          type="tel"
          autoComplete="tel"
          maxLength={30}
          defaultValue={phone}
          placeholder="Contoh: 081234567890"
        />
      </div>
      <div className="field">
        <label htmlFor="location">Lokasi</label>
        <input
          id="location"
          name="location"
          autoComplete="address-level2"
          maxLength={120}
          defaultValue={location}
          placeholder="Contoh: Jakarta Selatan"
        />
      </div>
      {state.error ? (
        <p className="notice" role="alert">
          {state.error}
        </p>
      ) : null}
      {state.success ? (
        <p className="notice" role="status">
          {state.success}
        </p>
      ) : null}
      <button
        className="btn btn-primary"
        type="submit"
        disabled={pending}
      >
        {pending ? "Menyimpan..." : "Simpan perubahan"}
      </button>
    </form>
  );
}
