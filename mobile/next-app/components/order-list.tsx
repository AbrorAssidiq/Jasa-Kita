import type { CustomerOrder } from "@/lib/data/customer";

const statusLabels: Record<CustomerOrder["status"], string> = {
  waiting_provider: "Menunggu provider",
  accepted: "Diterima",
  in_progress: "Sedang dikerjakan",
  completed: "Selesai",
  cancelled: "Dibatalkan",
};

const statusClasses: Record<CustomerOrder["status"], string> = {
  waiting_provider: "pending",
  accepted: "accepted",
  in_progress: "progress",
  completed: "completed",
  cancelled: "cancelled",
};

export function OrderList({ orders }: { orders: CustomerOrder[] }) {
  return (
    <div className="orders-list">
      {orders.map((order) => (
        <article className="order-card" key={order.id}>
          <div className="order-card-header">
            <div>
              <span className="order-reference">
                Pesanan #{order.id.slice(0, 8).toUpperCase()}
              </span>
              <time dateTime={order.created_at}>
                {new Intl.DateTimeFormat("id-ID", {
                  dateStyle: "short",
                }).format(new Date(order.created_at))}
              </time>
            </div>
            <span
              className={`order-status order-status-${statusClasses[order.status]}`}
            >
              {statusLabels[order.status]}
            </span>
          </div>
          <div className="order-card-body">
            <span className="order-provider-avatar" aria-hidden="true">
              {order.provider_name.slice(0, 1).toUpperCase()}
            </span>
            <div className="order-service-info">
              <span className="order-provider-name">{order.provider_name}</span>
              <h3>{order.service_title}</h3>
              <p>
                {order.category_name ?? "Layanan jasa"} ·{" "}
                {order.provider_location || "Lokasi belum ditentukan"}
              </p>
            </div>
          </div>
          <div className="order-card-footer">
            <span>Total pembayaran</span>
            <strong>
              Rp {new Intl.NumberFormat("id-ID").format(order.total)}
            </strong>
          </div>
        </article>
      ))}
    </div>
  );
}
