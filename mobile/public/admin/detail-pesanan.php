<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');

$rawOrderId = $_GET['id'] ?? '';
$orderId = filter_var($rawOrderId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$order = null;
$notes = [];
$databaseError = '';
$notesError = '';
$actionError = '';
$noteSaved = ($_GET['note'] ?? '') === 'saved';

if ($orderId === false) {
    http_response_code(404);
} elseif (!$pdo instanceof PDO) {
    $databaseError = 'Database belum terhubung. Detail pesanan tidak dapat dimuat.';
} else {
    try {
        $orderQuery = $pdo->prepare(
            "SELECT order_record.id, order_record.status, order_record.total, order_record.created_at,
                    service.title AS service_title, service.description AS service_description,
                    service.base_price, category.name AS category_name,
                    customer.name AS customer_name, customer.email AS customer_email,
                    customer.phone AS customer_phone,
                    COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name,
                    provider.email AS provider_email, provider.phone AS provider_phone,
                    provider.location AS provider_location
             FROM orders AS order_record
             JOIN services AS service ON service.id = order_record.service_id
             LEFT JOIN categories AS category ON category.id = service.category_id
             JOIN users AS customer ON customer.id = order_record.customer_id
             JOIN users AS provider ON provider.id = order_record.provider_id
             WHERE order_record.id = ?
             LIMIT 1"
        );
        $orderQuery->execute([$orderId]);
        $order = $orderQuery->fetch();
        if (!$order) {
            http_response_code(404);
        }
    } catch (PDOException $exception) {
        error_log('Unable to load Admin order detail: ' . $exception->getMessage());
        $databaseError = 'Detail pesanan belum dapat dimuat. Periksa koneksi dan struktur database.';
    }
}

if ($order) {
    $csrfSessionKey = 'admin_order_note_csrf_' . $orderId;
    if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
        $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
    }
    $csrfToken = $_SESSION[$csrfSessionKey];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $postedToken = $_POST['csrf_token'] ?? '';
        $noteInput = $_POST['note'] ?? '';
        $note = is_string($noteInput) ? trim($noteInput) : '';

        if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
            $actionError = 'Permintaan tidak valid. Muat ulang halaman, lalu coba lagi.';
        } elseif ($note === '') {
            $actionError = 'Catatan tindak lanjut tidak boleh kosong.';
        } elseif (strlen($note) > 4000) {
            $actionError = 'Catatan terlalu panjang. Maksimal 4.000 byte.';
        } else {
            try {
                $insertNote = $pdo->prepare(
                    'INSERT INTO admin_order_notes (order_id, admin_id, note) VALUES (?, ?, ?)'
                );
                $insertNote->execute([
                    $orderId,
                    (int) (current_user()['id'] ?? 0),
                    $note,
                ]);
                header('Location: /public/admin/detail-pesanan.php?id=' . $orderId . '&note=saved');
                exit;
            } catch (PDOException $exception) {
                error_log('Unable to save Admin order note: ' . $exception->getMessage());
                $actionError = 'Catatan belum dapat disimpan. Periksa struktur database, lalu coba lagi.';
            }
        }
    }

    try {
        $notesQuery = $pdo->prepare(
            'SELECT order_note.note, order_note.created_at, admin_user.name AS admin_name
             FROM admin_order_notes AS order_note
             LEFT JOIN users AS admin_user ON admin_user.id = order_note.admin_id
             WHERE order_note.order_id = ?
             ORDER BY order_note.created_at DESC, order_note.id DESC'
        );
        $notesQuery->execute([$orderId]);
        $notes = $notesQuery->fetchAll();
    } catch (PDOException $exception) {
        error_log('Unable to load Admin order notes: ' . $exception->getMessage());
        $notesError = 'Catatan tindak lanjut belum tersedia. Perbarui struktur database dari schema.sql.';
    }
}

$statusPresentation = $order
    ? admin_order_status_presentation((string) $order['status'])
    : ['Status tidak diketahui', 'is-warning'];
page_start('Detail pesanan', 'admin', 'Pesanan');
?>
<div class="admin-order-detail">
    <a class="admin-order-back" href="/public/admin/pesanan.php">← Kembali ke Data Pesanan</a>

    <?php if ($databaseError !== ''): ?>
        <div class="admin-alert" role="alert"><?= e($databaseError) ?></div>
    <?php elseif (!$order): ?>
        <section class="admin-order-detail-card admin-order-not-found">
            <h1>Pesanan tidak ditemukan</h1>
            <p>Periksa nomor pesanan atau kembali ke daftar pesanan.</p>
        </section>
    <?php else: ?>
        <?php $createdTimestamp = strtotime((string) $order['created_at']); ?>
        <header class="admin-order-detail-heading">
            <div>
                <span class="admin-eyebrow">Rincian pesanan</span>
                <h1>Pesanan #<?= e(str_pad((string) $order['id'], 5, '0', STR_PAD_LEFT)) ?></h1>
                <p>Dibuat <?= e(date('d/m/Y H:i', $createdTimestamp)) ?></p>
            </div>
            <span class="admin-status <?= e($statusPresentation[1]) ?>">
                <?= e($statusPresentation[0]) ?>
            </span>
        </header>

        <?php if ($noteSaved): ?>
            <div class="admin-order-success" role="status">Catatan tindak lanjut berhasil disimpan.</div>
        <?php endif; ?>
        <?php if ($actionError !== ''): ?>
            <div class="admin-alert" role="alert"><?= e($actionError) ?></div>
        <?php endif; ?>

        <div class="admin-order-detail-grid">
            <section class="admin-order-detail-card" aria-labelledby="admin-order-service-title">
                <div class="admin-order-card-heading">
                    <div>
                        <span class="admin-eyebrow">Informasi pekerjaan</span>
                        <h2 id="admin-order-service-title"><?= e($order['service_title']) ?></h2>
                    </div>
                </div>
                <dl class="admin-order-facts">
                    <div>
                        <dt>Kategori</dt>
                        <dd><?= e($order['category_name'] ?: 'Belum dikategorikan') ?></dd>
                    </div>
                    <div>
                        <dt>Harga layanan</dt>
                        <dd>Rp <?= e(number_format((float) $order['base_price'], 0, ',', '.')) ?></dd>
                    </div>
                    <div>
                        <dt>Total pesanan</dt>
                        <dd class="admin-order-grand-total">Rp <?= e(number_format((float) $order['total'], 0, ',', '.')) ?></dd>
                    </div>
                    <?php if (trim((string) $order['service_description']) !== ''): ?>
                        <div class="is-full">
                            <dt>Deskripsi</dt>
                            <dd><?= nl2br(e($order['service_description'])) ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
                <div class="admin-order-payment-note">
                    Rincian metode dan status pembayaran belum tersedia pada data pesanan yang tersimpan.
                </div>
            </section>

            <section class="admin-order-detail-card" aria-labelledby="admin-order-parties-title">
                <div class="admin-order-card-heading">
                    <div>
                        <span class="admin-eyebrow">Pihak terkait</span>
                        <h2 id="admin-order-parties-title">Pelanggan &amp; provider</h2>
                    </div>
                </div>
                <div class="admin-order-contact">
                    <h3>Pelanggan</h3>
                    <strong><?= e($order['customer_name']) ?></strong>
                    <a href="mailto:<?= e($order['customer_email']) ?>"><?= e($order['customer_email']) ?></a>
                    <span><?= e($order['customer_phone'] ?: 'Nomor telepon belum tersedia') ?></span>
                </div>
                <div class="admin-order-contact">
                    <h3>Provider</h3>
                    <strong><?= e($order['provider_name']) ?></strong>
                    <a href="mailto:<?= e($order['provider_email']) ?>"><?= e($order['provider_email']) ?></a>
                    <span><?= e($order['provider_phone'] ?: 'Nomor telepon belum tersedia') ?></span>
                    <?php if (!empty($order['provider_location'])): ?>
                        <span><?= e($order['provider_location']) ?></span>
                    <?php endif; ?>
                </div>
            </section>

            <section class="admin-order-detail-card" aria-labelledby="admin-order-status-title">
                <div class="admin-order-card-heading">
                    <div>
                        <span class="admin-eyebrow">Pemantauan</span>
                        <h2 id="admin-order-status-title">Status pesanan</h2>
                    </div>
                </div>
                <ol class="admin-order-timeline">
                    <li>
                        <span class="admin-order-timeline-marker is-complete" aria-hidden="true"></span>
                        <div>
                            <strong>Pesanan dibuat</strong>
                            <time datetime="<?= e(date('c', $createdTimestamp)) ?>">
                                <?= e(date('d/m/Y H:i', $createdTimestamp)) ?>
                            </time>
                        </div>
                    </li>
                    <li>
                        <span class="admin-order-timeline-marker is-current" aria-hidden="true"></span>
                        <div>
                            <strong>Status saat ini: <?= e($statusPresentation[0]) ?></strong>
                            <span>Waktu perubahan status terakhir belum tercatat.</span>
                        </div>
                    </li>
                </ol>
                <p class="admin-order-history-note">
                    Sistem belum menyimpan log perubahan status, jadi hanya status saat ini yang dapat ditampilkan.
                </p>
            </section>

            <section class="admin-order-detail-card" aria-labelledby="admin-order-notes-title">
                <div class="admin-order-card-heading">
                    <div>
                        <span class="admin-eyebrow">Tindak lanjut internal</span>
                        <h2 id="admin-order-notes-title">Catatan Admin</h2>
                    </div>
                    <span class="admin-order-note-count"><?= e((string) count($notes)) ?> catatan</span>
                </div>

                <?php if ($notesError !== ''): ?>
                    <div class="admin-alert" role="alert"><?= e($notesError) ?></div>
                <?php endif; ?>
                <form class="admin-order-note-form" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                    <label for="admin-order-note">Tambah catatan tindak lanjut</label>
                    <textarea
                        id="admin-order-note"
                        name="note"
                        rows="4"
                        maxlength="4000"
                        placeholder="Catatan ini hanya terlihat oleh Admin."
                        required
                    ></textarea>
                    <button class="admin-order-button" type="submit">Simpan catatan</button>
                </form>

                <?php if ($notes !== []): ?>
                    <div class="admin-order-notes-list">
                        <?php foreach ($notes as $note): ?>
                            <?php $noteTimestamp = strtotime((string) $note['created_at']); ?>
                            <article class="admin-order-note">
                                <header>
                                    <strong><?= e($note['admin_name'] ?: 'Admin') ?></strong>
                                    <time datetime="<?= e(date('c', $noteTimestamp)) ?>">
                                        <?= e(date('d/m/Y H:i', $noteTimestamp)) ?>
                                    </time>
                                </header>
                                <p><?= nl2br(e($note['note'])) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="admin-order-no-notes">Belum ada catatan tindak lanjut.</p>
                <?php endif; ?>
            </section>
        </div>
    <?php endif; ?>
</div>
<?php
page_end();
?>
