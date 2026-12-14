"use client";

import { useActionState } from "react";

import { createCustomerOrder } from "@/lib/actions/orders";
import { initialFormActionState } from "@/lib/actions/form-state";

export function OrderForm({
  serviceId,
  price,
}: {
  serviceId: string;
  price: number;
}) {
  const action = createCustomerOrder.bind(null, serviceId);
  const [state, formAction, pending] = useActionState(
    action,
    initialFormActionState,
  );

  return (
    <form className="profile-edit-form order-form" action={formAction}>
      <div className="field">
        <label htmlFor="description">Ceritakan kebutuhan pekerjaan</label>
        <textarea
          id="description"
          name="description"
          minLength={10}
          maxLength={1000}
          rows={5}
          placeholder="Jelaskan masalah, ukuran pekerjaan, atau detail penting lainnya."
          required
        />
      </div>
      <div className="field">
        <label htmlFor="serviceLocation">Alamat atau lokasi pekerjaan</label>
        <input
          id="serviceLocation"
          name="serviceLocation"
          autoComplete="street-address"
          maxLength={200}
          placeholder="Contoh: Kecamatan, kota"
          required
        />
      </div>
      <div className="field">
        <label htmlFor="scheduledFor">Tanggal yang diharapkan (opsional)</label>
        <input id="scheduledFor" name="scheduledFor" type="date" />
      </div>
      <div className="order-price-note">
        <span>Harga awal layanan</span>
        <strong>Rp {new Intl.NumberFormat("id-ID").format(price)}</strong>
        <small>Harga ini akan dicatat pada pesanan. Konfirmasi pekerjaan lanjutan dilakukan bersama penyedia.</small>
      </div>
      {state.error ? (
        <p className="notice" role="alert">
          {state.error}
        </p>
      ) : null}
      <button
        className="btn btn-primary"
        type="submit"
        disabled={pending}
      >
        {pending ? "Mengirim pesanan..." : "Kirim permintaan"}
      </button>
    </form>
  );
}
