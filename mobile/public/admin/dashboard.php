<?php
require_once __DIR__ . '/../../app/layout.php';
require_role('admin');
page_start('Dashboard Admin', 'admin', 'Dashboard');

$dashboardStats = null;
$monthlyOrders = [];
$recentOrders = [];
$dashboardError = '';

if ($pdo instanceof PDO) {
    try {
        $summary = $pdo->query(
            "SELECT
                (SELECT COUNT(*) FROM users WHERE role = 'customer') AS customer_count,
                (SELECT COUNT(*) FROM users WHERE role = 'provider') AS provider_count,
                (SELECT COUNT(*) FROM orders) AS order_count,
                (SELECT COUNT(*) FROM users WHERE role = 'provider' AND provider_status = 'pending') AS pending_provider_count"
        )->fetch();

        $dashboardStats = [
            'customers' => (int) $summary['customer_count'],
            'providers' => (int) $summary['provider_count'],
            'orders' => (int) $summary['order_count'],
            'pending_providers' => (int) $summary['pending_provider_count'],
        ];

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $firstMonth = new DateTimeImmutable('first day of this month');
        for ($offset = 5; $offset >= 0; $offset--) {
            $month = $firstMonth->modify('-' . $offset . ' months');
            $monthKey = $month->format('Y-m');
            $monthlyOrders[$monthKey] = [
                'label' => $monthNames[(int) $month->format('n') - 1],
                'count' => 0,
            ];
        }

        $trendQuery = $pdo->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS period, COUNT(*) AS order_count
             FROM orders
             WHERE created_at >= ?
             GROUP BY DATE_FORMAT(created_at, '%Y-%m')
             ORDER BY period"
        );
        $trendQuery->execute([$firstMonth->modify('-5 months')->format('Y-m-d 00:00:00')]);
        foreach ($trendQuery->fetchAll() as $row) {
            if (isset($monthlyOrders[$row['period']])) {
                $monthlyOrders[$row['period']]['count'] = (int) $row['order_count'];
            }
        }

        $recentOrders = $pdo->query(
            "SELECT order_record.id, order_record.status, order_record.created_at,
                    service.title AS service_title,
                    customer.name AS customer_name,
                    COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name
             FROM orders AS order_record
             JOIN services AS service ON service.id = order_record.service_id
             JOIN users AS customer ON customer.id = order_record.customer_id
             JOIN users AS provider ON provider.id = order_record.provider_id
             ORDER BY order_record.created_at DESC, order_record.id DESC
             LIMIT 6"
        )->fetchAll();
    } catch (PDOException $exception) {
        error_log('Unable to load Admin dashboard data: ' . $exception->getMessage());
        $dashboardStats = null;
        $monthlyOrders = [];
        $recentOrders = [];
        $dashboardError = 'Ringkasan Admin belum dapat dimuat. Periksa koneksi dan struktur database.';
    }
} else {
    $dashboardError = 'Database belum terhubung. Periksa konfigurasi MySQL untuk memuat ringkasan Admin.';
}

$largestMonthlyOrderCount = 1;
foreach ($monthlyOrders as $monthData) {
    $largestMonthlyOrderCount = max($largestMonthlyOrderCount, $monthData['count']);
}

$orderStatusLabels = [
    'waiting_provider' => ['Menunggu', 'is-warning'],
    'accepted' => ['Diterima', ''],
    'in_progress' => ['Dikerjakan', ''],
    'completed' => ['Selesai', 'is-done'],
    'cancelled' => ['Dibatalkan', 'is-closed'],
    'rejected' => ['Ditolak', 'is-closed'],
];
?>
<div class="admin-dashboard">
    <header class="admin-dashboard-heading">
        <div>
            <span class="admin-eyebrow">Jasa Kita · Area Administrasi</span>
            <h1>Dashboard Admin</h1>
            <p>Ringkasan kondisi dan aktivitas platform Jasa Kita.</p>
        </div>
        <span class="admin-period-label">
            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>
            <?= e(date('d/m/Y')) ?>
        </span>
    </header>

    <?php if ($dashboardError !== ''): ?>
        <div class="admin-alert" role="alert"><?= e($dashboardError) ?></div>
    <?php endif; ?>

    <section class="admin-stats" aria-label="Ringkasan platform">
        <a class="admin-stat-card" href="/public/admin/pengguna.php?role=customer">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M18 15a4.5 4.5 0 0 1 2.5 4"/></svg>
            </span>
            <span class="admin-stat-copy">
                <span>Total Pelanggan</span>
                <strong><?= $dashboardStats === null ? '—' : e(number_format($dashboardStats['customers'], 0, ',', '.')) ?></strong>
            </span>
        </a>
        <a class="admin-stat-card" href="/public/admin/pengguna.php?role=provider">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/></svg>
            </span>
            <span class="admin-stat-copy">
                <span>Total Provider</span>
                <strong><?= $dashboardStats === null ? '—' : e(number_format($dashboardStats['providers'], 0, ',', '.')) ?></strong>
            </span>
        </a>
        <a class="admin-stat-card" href="/public/admin/pesanan.php">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z"/><path d="M9 8h6M9 11h6"/></svg>
            </span>
            <span class="admin-stat-copy">
                <span>Total Pesanan</span>
                <strong><?= $dashboardStats === null ? '—' : e(number_format($dashboardStats['orders'], 0, ',', '.')) ?></strong>
            </span>
        </a>
        <a class="admin-stat-card" href="/public/admin/verifikasi.php">
            <span class="admin-stat-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
            </span>
            <span class="admin-stat-copy">
                <span>Perlu Ditinjau</span>
                <strong><?= $dashboardStats === null ? '—' : e(number_format($dashboardStats['pending_providers'], 0, ',', '.')) ?></strong>
                <small>Provider menunggu verifikasi</small>
            </span>
        </a>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-card" aria-labelledby="admin-order-trend-title">
            <div class="admin-card-heading">
                <div>
                    <h2 id="admin-order-trend-title">Tren pesanan</h2>
                    <p>Pesanan per bulan · enam bulan terakhir</p>
                </div>
            </div>
            <?php if ($monthlyOrders === []): ?>
                <div class="admin-empty">
                    <strong>Data pesanan belum tersedia</strong>
                    <span>Grafik akan tampil setelah database terhubung.</span>
                </div>
            <?php else: ?>
                <div class="admin-chart" role="img" aria-label="Grafik jumlah pesanan dalam enam bulan terakhir">
                    <?php foreach ($monthlyOrders as $monthData): ?>
                        <?php $barHeight = max(4, (int) round($monthData['count'] / $largestMonthlyOrderCount * 100)); ?>
                        <div class="admin-chart-column">
                            <div class="admin-chart-bar-area">
                                <span class="admin-chart-value"><?= e(number_format($monthData['count'], 0, ',', '.')) ?></span>
                                <span class="admin-chart-bar" style="height: <?= $barHeight ?>%"></span>
                            </div>
                            <span class="admin-chart-month"><?= e($monthData['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-card" aria-labelledby="admin-recent-orders-title">
            <div class="admin-card-heading">
                <div>
                    <h2 id="admin-recent-orders-title">Aktivitas terbaru</h2>
                    <p>Pesanan yang baru tercatat di platform</p>
                </div>
                <a href="/public/admin/pesanan.php">Semua pesanan →</a>
            </div>
            <?php if ($recentOrders === []): ?>
                <div class="admin-empty">
                    <strong>Belum ada aktivitas pesanan</strong>
                    <span>Pesanan terbaru akan muncul di sini.</span>
                </div>
            <?php else: ?>
                <div class="admin-recent-list">
                    <?php foreach ($recentOrders as $order): ?>
                        <?php
                        [$statusLabel, $statusClass] = $orderStatusLabels[$order['status']] ?? ['Dalam proses', ''];
                        $createdAt = strtotime($order['created_at']);
                        ?>
                        <a class="admin-recent-item" href="/public/admin/detail-pesanan.php?id=<?= (int) $order['id'] ?>">
                            <span class="admin-recent-marker" aria-hidden="true">#</span>
                            <span class="admin-recent-copy">
                                <strong><?= e($order['service_title']) ?></strong>
                                <span><?= e($order['customer_name']) ?> · <?= e($order['provider_name']) ?></span>
                            </span>
                            <span class="admin-recent-meta">
                                <span class="admin-status <?= e($statusClass) ?>"><?= e($statusLabel) ?></span>
                                <time datetime="<?= e(date('c', $createdAt)) ?>"><?= e(date('d M', $createdAt)) ?></time>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <section aria-labelledby="admin-quick-actions-title">
        <div class="admin-card-heading">
            <div>
                <h2 id="admin-quick-actions-title">Akses cepat</h2>
                <p>Pintasan ke tugas Admin yang sering digunakan.</p>
            </div>
        </div>
        <div class="admin-quick-actions">
            <a class="admin-quick-action" href="/public/admin/verifikasi.php">
                <span class="admin-quick-action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></svg></span>
                <span><strong>Verifikasi Provider</strong><span>Periksa pengajuan akun</span></span>
            </a>
            <a class="admin-quick-action" href="/public/admin/pesanan.php">
                <span class="admin-quick-action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z"/></svg></span>
                <span><strong>Data Pesanan</strong><span>Pantau proses pesanan</span></span>
            </a>
            <a class="admin-quick-action" href="/public/admin/pengguna.php?role=customer">
                <span class="admin-quick-action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/></svg></span>
                <span><strong>Data Pelanggan</strong><span>Kelola akun pengguna</span></span>
            </a>
            <a class="admin-quick-action" href="/public/admin/laporan.php">
                <span class="admin-quick-action-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 19V9m5 10V5m5 14v-7m5 7V3M2 21h20"/></svg></span>
                <span><strong>Laporan</strong><span>Lihat ringkasan platform</span></span>
            </a>
        </div>
    </section>
</div>
<?php
page_end();
?>
