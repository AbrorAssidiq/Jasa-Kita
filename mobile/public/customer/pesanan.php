<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');

$orders = [];
$stats = [
    'total' => 0,
    'active' => 0,
    'completed' => 0,
    'cancelled' => 0,
];
$databaseError = '';

if ($pdo instanceof PDO) {
    $customerId = (int) (current_user()['id'] ?? 0);
    $statsQuery = $pdo->prepare(
        "SELECT COUNT(*) AS total,
                SUM(CASE WHEN status IN ('waiting_provider', 'accepted', 'in_progress') THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled
         FROM orders
         WHERE customer_id = ?"
    );
    $statsQuery->execute([$customerId]);
    $stats = array_map('intval', $statsQuery->fetch(PDO::FETCH_ASSOC));

    $ordersQuery = $pdo->prepare(
        'SELECT order_record.id, order_record.status, order_record.total, order_record.created_at,
                service.title AS service_title, category.name AS category_name,
                COALESCE(NULLIF(provider.business_name, \'\'), provider.name) AS provider_name,
                provider.email AS provider_email,
                provider.location
         FROM orders AS order_record
         JOIN services AS service ON service.id = order_record.service_id
         LEFT JOIN categories AS category ON category.id = service.category_id
         JOIN users AS provider ON provider.id = order_record.provider_id
         WHERE order_record.customer_id = ?
         ORDER BY order_record.created_at DESC, order_record.id DESC
         LIMIT 50'
    );
    $ordersQuery->execute([$customerId]);
    $orders = $ordersQuery->fetchAll();
} else {
    $databaseError = 'Data pesanan tidak dapat dimuat. Periksa koneksi database.';
}

$statusLabels = [
    'waiting_provider' => 'Menunggu provider',
    'accepted' => 'Diterima',
    'in_progress' => 'Sedang dikerjakan',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
];
$statusClasses = [
    'waiting_provider' => 'pending',
    'accepted' => 'accepted',
    'in_progress' => 'progress',
    'completed' => 'completed',
    'cancelled' => 'cancelled',
];

page_start('Daftar pesanan','customer','Pesanan','customer-orders-page');
section_heading('CUSTOMER · JASA KITA','Pesanan saya','Pantau status dan riwayat layanan yang pernah Anda pesan.');
?>
<div class="customer-orders">
    <?php if ($databaseError !== ''): ?>
        <div class="notice" role="alert"><?= e($databaseError) ?></div>
    <?php else: ?>
        <div class="stats orders-summary" data-reveal>
            <div class="stat"><span>Total pesanan</span><strong><?= $stats['total'] ?></strong></div>
            <div class="stat"><span>Sedang berjalan</span><strong><?= $stats['active'] ?></strong></div>
            <div class="stat"><span>Selesai</span><strong><?= $stats['completed'] ?></strong></div>
            <div class="stat"><span>Dibatalkan</span><strong><?= $stats['cancelled'] ?></strong></div>
        </div>

        <section class="orders-section" aria-labelledby="orders-list-title">
            <div class="orders-section-heading">
                <h2 id="orders-list-title">Riwayat pesanan</h2>
                <span><?= count($orders) ?> pesanan</span>
            </div>

            <?php if ($orders === []): ?>
                <div class="service-empty-state">
                    <strong>Belum ada pesanan</strong>
                    <p>Pesanan layanan yang Anda buat akan muncul di sini.</p>
                    <a class="btn btn-primary" href="/public/customer/jelajahi-layanan.php">Cari layanan</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $status = $order['status'];
                        $statusLabel = $statusLabels[$status] ?? $status;
                        $statusClass = $statusClasses[$status] ?? 'unknown';
                        ?>
                        <article class="order-card">
                            <div class="order-card-header">
                                <div>
                                    <span class="order-reference">Pesanan #<?= e(str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT)) ?></span>
                                    <time datetime="<?= e(date('Y-m-d', strtotime($order['created_at']))) ?>">
                                        <?= e(date('d/m/Y', strtotime($order['created_at']))) ?>
                                    </time>
                                </div>
                                <span class="order-status order-status-<?= e($statusClass) ?>"><?= e($statusLabel) ?></span>
                            </div>
                            <div class="order-card-body">
                                <div class="order-provider-avatar" aria-hidden="true"><?= e(strtoupper(substr($order['provider_name'], 0, 1))) ?></div>
                                <div class="order-service-info">
                                    <span class="order-provider-name">
                                        <?= e($order['provider_name']) ?>
                                        <?php if (str_ends_with($order['provider_email'], '@example.test')): ?>
                                            <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                                        <?php endif; ?>
                                    </span>
                                    <h3><?= e($order['service_title']) ?></h3>
                                    <p><?= e($order['category_name'] ?? 'Layanan jasa') ?> · <?= e($order['location'] ?: 'Lokasi belum ditentukan') ?></p>
                                </div>
                            </div>
                            <div class="order-card-footer">
                                <span>Total pembayaran</span>
                                <strong>Rp <?= e(number_format((float) $order['total'], 0, ',', '.')) ?></strong>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>
<?php
page_end();
?>
