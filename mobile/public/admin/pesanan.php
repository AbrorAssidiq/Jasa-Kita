<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Manajemen pesanan', 'admin', 'Pesanan');

$statusOptions = [
    'all' => 'Semua status',
    'waiting_provider' => 'Menunggu provider',
    'accepted' => 'Diterima',
    'in_progress' => 'Sedang dikerjakan',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
    'rejected' => 'Ditolak',
];
$filterError = '';
$databaseError = '';
$search = $_GET['q'] ?? '';
if (!is_string($search)) {
    $search = '';
    $filterError = 'Kata kunci pencarian tidak valid.';
} else {
    $search = trim($search);
}
if (strlen($search) > 100) {
    $search = substr($search, 0, 100);
    $filterError = 'Pencarian dibatasi hingga 100 karakter.';
}

$status = $_GET['status'] ?? 'all';
if (!is_string($status) || !array_key_exists($status, $statusOptions)) {
    $status = 'all';
    $filterError = 'Filter status tidak dikenali. Silakan pilih status yang tersedia.';
}

$parseDate = static function ($value): ?string {
    if (!is_string($value) || $value === '') {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    return $date !== false && $date->format('Y-m-d') === $value ? $value : null;
};
$startDateInput = $_GET['from'] ?? '';
$endDateInput = $_GET['to'] ?? '';
if (!is_string($startDateInput) || !is_string($endDateInput)) {
    $filterError = 'Format tanggal tidak valid. Pilih tanggal melalui kalender.';
    $startDateInput = '';
    $endDateInput = '';
}
$startDate = $parseDate($startDateInput);
$endDate = $parseDate($endDateInput);

if (($startDateInput !== '' && $startDate === null)
    || ($endDateInput !== '' && $endDate === null)) {
    $filterError = 'Format tanggal tidak valid. Pilih tanggal melalui kalender.';
}
if ($startDate !== null && $endDate !== null && $startDate > $endDate) {
    $startDate = null;
    $endDate = null;
    $filterError = 'Tanggal awal tidak boleh melewati tanggal akhir.';
}

$stats = null;
$orders = [];
$totalRows = 0;
$pageSize = 10;
$pageInput = $_GET['page'] ?? '1';
$requestedPage = is_string($pageInput)
    ? filter_var($pageInput, FILTER_VALIDATE_INT)
    : false;
$page = is_int($requestedPage) && $requestedPage > 0 ? $requestedPage : 1;
if (array_key_exists('page', $_GET) && $page === 1 && $pageInput !== '1') {
    $filterError = 'Nomor halaman tidak valid. Menampilkan halaman pertama.';
}

if ($pdo instanceof PDO) {
    try {
        $statsRow = $pdo->query(
            "SELECT COUNT(*) AS total,
                    COALESCE(SUM(status = 'waiting_provider'), 0) AS waiting,
                    COALESCE(SUM(status IN ('accepted', 'in_progress')), 0) AS active,
                    COALESCE(SUM(status = 'completed'), 0) AS completed,
                    COALESCE(SUM(status IN ('cancelled', 'rejected')), 0) AS closed
             FROM orders"
        )->fetch();
        $stats = array_map('intval', $statsRow);

        $baseQuery = "
            FROM orders AS order_record
            JOIN services AS service ON service.id = order_record.service_id
            JOIN users AS customer ON customer.id = order_record.customer_id
            JOIN users AS provider ON provider.id = order_record.provider_id
        ";
        $conditions = [];
        $parameters = [];

        if ($status !== 'all') {
            $conditions[] = 'order_record.status = ?';
            $parameters[] = $status;
        }
        if ($search !== '') {
            $conditions[] = "(
                CAST(order_record.id AS CHAR) LIKE ?
                OR customer.name LIKE ?
                OR COALESCE(NULLIF(provider.business_name, ''), provider.name) LIKE ?
                OR service.title LIKE ?
            )";
            $searchTerm = '%' . $search . '%';
            array_push($parameters, $searchTerm, $searchTerm, $searchTerm, $searchTerm);
        }
        if ($startDate !== null) {
            $conditions[] = 'order_record.created_at >= ?';
            $parameters[] = $startDate . ' 00:00:00';
        }
        if ($endDate !== null) {
            $conditions[] = 'order_record.created_at < DATE_ADD(?, INTERVAL 1 DAY)';
            $parameters[] = $endDate . ' 00:00:00';
        }

        $whereClause = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);
        $countQuery = $pdo->prepare('SELECT COUNT(*) ' . $baseQuery . $whereClause);
        $countQuery->execute($parameters);
        $totalRows = (int) $countQuery->fetchColumn();
        $pageCount = max(1, (int) ceil($totalRows / $pageSize));
        $page = min($page, $pageCount);
        $offset = ($page - 1) * $pageSize;

        $ordersQuery = $pdo->prepare(
            "SELECT order_record.id, order_record.status, order_record.total, order_record.created_at,
                    service.title AS service_title,
                    customer.name AS customer_name,
                    COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name
             $baseQuery
             $whereClause
             ORDER BY order_record.created_at DESC, order_record.id DESC
             LIMIT $pageSize OFFSET $offset"
        );
        $ordersQuery->execute($parameters);
        $orders = $ordersQuery->fetchAll();
    } catch (PDOException $exception) {
        error_log('Unable to load Admin order management data: ' . $exception->getMessage());
        $stats = null;
        $orders = [];
        $totalRows = 0;
        $databaseError = 'Data pesanan belum dapat dimuat. Periksa koneksi dan struktur database.';
    }
} else {
    $databaseError = 'Database belum terhubung. Periksa konfigurasi MySQL untuk memuat pesanan.';
}

$pageCount = max(1, (int) ceil($totalRows / $pageSize));
$paginationUrl = static function (int $targetPage) use (
    $search,
    $status,
    $startDateInput,
    $endDateInput
): string {
    $query = ['page' => $targetPage];
    if ($search !== '') {
        $query['q'] = $search;
    }
    if ($status !== 'all') {
        $query['status'] = $status;
    }
    if ($startDateInput !== '') {
        $query['from'] = $startDateInput;
    }
    if ($endDateInput !== '') {
        $query['to'] = $endDateInput;
    }

    return '?' . http_build_query($query);
};
?>
<div class="admin-orders">
    <header class="admin-orders-heading">
        <div>
            <span class="admin-eyebrow">Jasa Kita · Area Administrasi</span>
            <h1>Data Pesanan</h1>
            <p>Pantau pesanan, status pekerjaan, pelanggan, dan provider.</p>
        </div>
    </header>

    <?php if ($databaseError !== ''): ?>
        <div class="admin-alert" role="alert"><?= e($databaseError) ?></div>
    <?php endif; ?>
    <?php if ($filterError !== ''): ?>
        <div class="admin-alert" role="alert"><?= e($filterError) ?></div>
    <?php endif; ?>

    <?php if ($stats !== null): ?>
        <section class="admin-order-stats" aria-label="Ringkasan pesanan">
            <article class="admin-order-stat">
                <span>Total pesanan</span>
                <strong><?= e(number_format($stats['total'], 0, ',', '.')) ?></strong>
            </article>
            <article class="admin-order-stat is-warning">
                <span>Menunggu provider</span>
                <strong><?= e(number_format($stats['waiting'], 0, ',', '.')) ?></strong>
            </article>
            <article class="admin-order-stat is-progress">
                <span>Sedang diproses</span>
                <strong><?= e(number_format($stats['active'], 0, ',', '.')) ?></strong>
            </article>
            <article class="admin-order-stat is-complete">
                <span>Selesai</span>
                <strong><?= e(number_format($stats['completed'], 0, ',', '.')) ?></strong>
            </article>
            <article class="admin-order-stat is-closed">
                <span>Dibatalkan / ditolak</span>
                <strong><?= e(number_format($stats['closed'], 0, ',', '.')) ?></strong>
            </article>
        </section>
    <?php endif; ?>

    <section class="admin-orders-panel" aria-labelledby="admin-orders-list-title">
        <form class="admin-order-filters" method="get">
            <label class="admin-order-search">
                <span>Cari pesanan</span>
                <input
                    type="search"
                    name="q"
                    value="<?= e($search) ?>"
                    placeholder="ID, layanan, pelanggan, provider"
                >
            </label>
            <label>
                <span>Status</span>
                <select name="status">
                    <?php foreach ($statusOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                <span>Dari tanggal</span>
                <input type="date" name="from" value="<?= e($startDateInput) ?>">
            </label>
            <label>
                <span>Sampai tanggal</span>
                <input type="date" name="to" value="<?= e($endDateInput) ?>">
            </label>
            <div class="admin-order-filter-actions">
                <button class="admin-order-button" type="submit">Terapkan</button>
                <a class="admin-order-reset" href="/public/admin/pesanan.php">Reset</a>
            </div>
        </form>

        <div class="admin-orders-list-heading">
            <div>
                <h2 id="admin-orders-list-title">Daftar pesanan</h2>
                <p><?= e(number_format($totalRows, 0, ',', '.')) ?> pesanan ditemukan</p>
            </div>
            <?php if ($totalRows > 0): ?>
                <span>Halaman <?= e((string) $page) ?> dari <?= e((string) $pageCount) ?></span>
            <?php endif; ?>
        </div>

        <?php if ($databaseError !== ''): ?>
            <div class="admin-orders-empty" role="status">
                Daftar tidak tersedia sampai koneksi database pulih.
            </div>
        <?php elseif ($orders === []): ?>
            <div class="admin-orders-empty" role="status">
                <strong><?= $search !== '' || $status !== 'all' || $startDateInput !== '' || $endDateInput !== ''
                    ? 'Tidak ada pesanan yang cocok'
                    : 'Belum ada pesanan' ?></strong>
                <span>Ubah filter atau kata kunci untuk melihat hasil lainnya.</span>
            </div>
        <?php else: ?>
            <div class="table-wrap admin-orders-table-wrap">
                <table class="table admin-orders-table">
                    <thead>
                        <tr>
                            <th scope="col">Pesanan</th>
                            <th scope="col">Layanan</th>
                            <th scope="col">Pelanggan / Provider</th>
                            <th scope="col">Total</th>
                            <th scope="col">Status</th>
                            <th scope="col">Dibuat</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <?php
                            [$statusLabel, $statusClass] = admin_order_status_presentation((string) $order['status']);
                            $createdTimestamp = strtotime((string) $order['created_at']);
                            ?>
                            <tr>
                                <td><strong>#<?= e(str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT)) ?></strong></td>
                                <td><?= e($order['service_title']) ?></td>
                                <td>
                                    <span class="admin-order-person"><?= e($order['customer_name']) ?></span>
                                    <span class="admin-order-subtext">Provider: <?= e($order['provider_name']) ?></span>
                                </td>
                                <td class="admin-order-total">Rp <?= e(number_format((float) $order['total'], 0, ',', '.')) ?></td>
                                <td><span class="admin-status <?= e($statusClass) ?>"><?= e($statusLabel) ?></span></td>
                                <td>
                                    <time datetime="<?= e(date('c', $createdTimestamp)) ?>">
                                        <?= e(date('d/m/Y H:i', $createdTimestamp)) ?>
                                    </time>
                                </td>
                                <td>
                                    <a class="admin-order-detail-link" href="/public/admin/detail-pesanan.php?id=<?= (int) $order['id'] ?>">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pageCount > 1): ?>
                <nav class="admin-order-pagination" aria-label="Halaman daftar pesanan">
                    <?php if ($page > 1): ?>
                        <a href="<?= e($paginationUrl($page - 1)) ?>">Sebelumnya</a>
                    <?php else: ?>
                        <span class="is-disabled">Sebelumnya</span>
                    <?php endif; ?>
                    <?php if ($page < $pageCount): ?>
                        <a href="<?= e($paginationUrl($page + 1)) ?>">Berikutnya</a>
                    <?php else: ?>
                        <span class="is-disabled">Berikutnya</span>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
<?php
page_end();
?>
