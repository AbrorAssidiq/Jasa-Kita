import Link from "next/link";
import { connection } from "next/server";

import { CustomerGate } from "@/components/customer-gate";
import { PageFrame } from "@/components/page-frame";
import { getCustomerContext } from "@/lib/data/customer";

export const instant = false;

export default async function CustomerChatPage() {
  await connection();
  const customer = await getCustomerContext();

  if (
    customer.status !== "ready" &&
    customer.status !== "unconfigured"
  ) {
    return (
      <PageFrame
        role="customer"
        pageClass="customer-chat-page"
        active="Chat"
      >
        <section className="section-heading">
          <span className="eyebrow">CUSTOMER · JASA KITA</span>
          <h1>Pesan</h1>
          <p>Lihat percakapan terkait provider dari pesanan Anda.</p>
        </section>
        <CustomerGate status={customer.status} />
      </PageFrame>
    );
  }

  const preview = customer.status === "unconfigured";

  return (
    <PageFrame role="customer" pageClass="customer-chat-page" active="Chat">
      <section className="section-heading">
        <span className="eyebrow">CUSTOMER · JASA KITA</span>
        <h1>Pesan</h1>
        <p>Lihat percakapan terkait provider dari pesanan Anda.</p>
      </section>
      <div className="chat-inbox">
        <div className="chat-inbox-heading">
          <div>
            <h2>Percakapan</h2>
            <p>
              {preview
                ? "Percakapan akan muncul setelah akun dan pesanan terhubung."
                : "Fitur percakapan belum terhubung pada tahap ini."}
            </p>
          </div>
          {preview ? <span className="chat-demo-note">Pratinjau</span> : null}
        </div>
        <div className="service-empty-state">
          <strong>
            Fitur pesan belum tersedia
          </strong>
          <p>
            {preview
              ? "Data percakapan tidak ditampilkan sebelum fitur pesan dan database aktif."
              : "Riwayat percakapan akan tampil setelah fitur pesan dihubungkan."}
          </p>
          <Link className="btn btn-primary" href="/layanan">
            Cari layanan
          </Link>
        </div>
      </div>
    </PageFrame>
  );
}
