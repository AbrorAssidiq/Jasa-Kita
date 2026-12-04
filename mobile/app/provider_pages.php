<?php

function provider_page_config(string $page): array
{
    $pages = [
        'dashboard' => [
            'title' => 'Beranda Provider',
            'heading' => 'Ruang kerja penyedia',
            'description' => 'Kelola layanan, permintaan pelanggan, dan aktivitas usahamu.',
            'active' => 'Dashboard',
            'view' => 'dashboard',
        ],
        'pesanan' => [
            'title' => 'Pesanan masuk',
            'heading' => 'Permintaan pesanan',
            'description' => 'Periksa permintaan pelanggan dan pantau pekerjaan aktif.',
            'active' => 'Pesanan',
            'view' => 'orders',
        ],
        'detail-pesanan' => [
            'title' => 'Detail pesanan',
            'heading' => 'Detail pesanan',
            'description' => 'Informasi layanan, pelanggan, dan status pekerjaan.',
            'active' => 'Pesanan',
            'view' => 'order-detail',
        ],
        'konfirmasi-pesanan' => [
            'title' => 'Konfirmasi pesanan',
            'heading' => 'Pesanan baru',
            'description' => 'Tinjau permintaan yang menunggu tanggapanmu.',
            'active' => 'Pesanan',
            'view' => 'pending-orders',
        ],
        'chat' => [
            'title' => 'Percakapan',
            'heading' => 'Chat pelanggan',
            'description' => 'Koordinasikan kebutuhan pekerjaan dengan pelanggan.',
            'active' => '',
            'view' => 'empty',
            'empty_title' => 'Belum ada percakapan',
            'empty_description' => 'Percakapan akan muncul setelah ada pesanan yang dapat dibahas.',
            'empty_link' => '/public/provider/pesanan.php',
            'empty_link_text' => 'Lihat pesanan',
        ],
        'jadwal' => [
            'title' => 'Jam operasional',
            'heading' => 'Atur ketersediaan waktu',
            'description' => 'Informasikan waktu layanan agar pelanggan dapat menyesuaikan jadwal.',
            'active' => '',
            'view' => 'schedule',
        ],
        'layanan' => [
            'title' => 'Layanan jasa',
            'heading' => 'Layanan yang ditawarkan',
            'description' => 'Tinjau daftar layanan dan harga yang tersedia di profilmu.',
            'active' => 'Layanan',
            'view' => 'services',
        ],
        'tambah-layanan' => [
            'title' => 'Tambah layanan',
            'heading' => 'Informasi jasa',
            'description' => 'Atur kategori, nama usaha, deskripsi, dan harga layanan.',
            'active' => 'Layanan',
            'view' => 'service-form',
        ],
        'edit-layanan' => [
            'title' => 'Edit layanan',
            'heading' => 'Perbarui informasi jasa',
            'description' => 'Pastikan informasi layanan yang ditampilkan tetap akurat.',
            'active' => 'Layanan',
            'view' => 'service-form',
        ],
        'verifikasi' => [
            'title' => 'Verifikasi Provider',
            'heading' => 'Unggah dokumen',
            'description' => 'Dokumen identitas diperlukan untuk pemeriksaan akun Provider.',
            'active' => '',
            'view' => 'verification',
        ],
        'status-verifikasi' => [
            'title' => 'Status verifikasi',
            'heading' => 'Status pengajuan',
            'description' => 'Pantau pemeriksaan data dan dokumen oleh Admin.',
            'active' => '',
            'view' => 'verification-status',
        ],
        'progres-pekerjaan' => [
            'title' => 'Progres pekerjaan',
            'heading' => 'Perbarui progres',
            'description' => 'Pantau tahap pengerjaan dan informasikan perkembangan kepada pelanggan.',
            'active' => 'Pesanan',
            'view' => 'work-progress',
        ],
        'mulai-pekerjaan' => [
            'title' => 'Mulai pekerjaan',
            'heading' => 'Konfirmasi awal pekerjaan',
            'description' => 'Periksa detail pesanan sebelum pekerjaan dimulai.',
            'active' => 'Pesanan',
            'view' => 'work-progress',
        ],
        'riwayat-material' => [
            'title' => 'Riwayat material',
            'heading' => 'Pengajuan biaya material',
            'description' => 'Lihat status persetujuan material yang diajukan kepada pelanggan.',
            'active' => '',
            'view' => 'materials',
        ],
        'ajukan-material' => [
            'title' => 'Ajukan material',
            'heading' => 'Rincian kebutuhan material',
            'description' => 'Rincikan material dan biaya tambahan sebelum pembelian.',
            'active' => '',
            'view' => 'material-form',
        ],
        'pendapatan' => [
            'title' => 'Pendapatan',
            'heading' => 'Penghasilan dan pencairan',
            'description' => 'Tinjau pendapatan bersih, transaksi, dan status pencairan.',
            'active' => 'Pendapatan',
            'view' => 'income',
        ],
        'riwayat-transaksi' => [
            'title' => 'Riwayat transaksi',
            'heading' => 'Riwayat pendapatan',
            'description' => 'Rincian pembayaran dan pencairan dana dari pekerjaan.',
            'active' => 'Pendapatan',
            'view' => 'transactions',
        ],
        'pengaturan' => [
            'title' => 'Pengaturan Provider',
            'heading' => 'Pengaturan akun',
            'description' => 'Kelola informasi profil, wilayah layanan, dan keamanan akun.',
            'active' => '',
            'view' => 'settings',
        ],
        'notifikasi' => [
            'title' => 'Notifikasi',
            'heading' => 'Pembaruan aktivitas',
            'description' => 'Informasi terbaru tentang pesanan dan status akun.',
            'active' => '',
            'view' => 'notifications',
        ],
        'ulasan' => [
            'title' => 'Ulasan pelanggan',
            'heading' => 'Reputasi layanan',
            'description' => 'Lihat masukan pelanggan setelah pekerjaan selesai.',
            'active' => '',
            'view' => 'reviews',
        ],
    ];

    if (!isset($pages[$page])) {
        throw new InvalidArgumentException('Halaman Provider tidak dikenal.');
    }

    return $pages[$page];
}

function provider_page(string $page): void
{
    global $pdo;

    $config = provider_page_config($page);
    $serviceFormState = null;
    if (
        $config['view'] === 'service-form'
        && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
        && $pdo instanceof PDO
    ) {
        $serviceFormState = provider_process_service_form($pdo, $page === 'edit-layanan');
    }

    page_start($config['title'], 'provider', $config['active']);
    if ($page !== 'dashboard') {
        section_heading('PROVIDER · JASA KITA', $config['heading'], $config['description']);
    }

    if (!$pdo instanceof PDO) {
        echo '<div class="provider-notice provider-notice-error" role="alert">Data Provider tidak dapat dimuat. Periksa koneksi database lalu muat ulang halaman.</div>';
        provider_render_empty('Koneksi database belum tersedia', 'Informasi pada halaman ini akan tampil setelah koneksi database pulih.', null, null);
        page_end();
        return;
    }

    switch ($config['view']) {
        case 'dashboard':
            provider_render_dashboard($pdo);
            break;
        case 'orders':
            provider_render_orders($pdo, false, 30, true);
            break;
        case 'pending-orders':
            provider_render_orders($pdo, true);
            break;
        case 'order-detail':
            provider_render_order_detail($pdo);
            break;
        case 'services':
            provider_render_services($pdo);
            break;
        case 'verification':
            provider_render_verification($pdo, false);
            break;
        case 'verification-status':
            provider_render_verification($pdo, true);
            break;
        case 'service-form':
            provider_render_service_form($pdo, $page === 'edit-layanan', $serviceFormState);
            break;
        case 'material-form':
            provider_render_material_form();
            break;
        case 'work-progress':
            provider_render_work_progress($pdo);
            break;
        case 'schedule':
            provider_render_empty(
                'Belum ada jadwal operasional',
                'Pengaturan hari dan jam layanan belum tersimpan. Jadwal yang ditambahkan nantinya akan membantu pelanggan memilih waktu kunjungan.',
                null,
                null
            );
            break;
        case 'materials':
            provider_render_empty(
                'Belum ada pengajuan material',
                'Pengajuan biaya tambahan akan tercatat di sini setelah fitur persetujuan material tersedia.',
                '/public/provider/pesanan.php',
                'Lihat pesanan'
            );
            break;
        case 'income':
        case 'transactions':
            provider_render_empty(
                'Belum ada transaksi',
                'Rincian pembayaran dan pencairan akan tampil setelah transaksi Provider tersedia.',
                '/public/provider/pesanan.php',
                'Lihat pesanan'
            );
            break;
        case 'notifications':
            provider_render_empty(
                'Belum ada pembaruan',
                'Notifikasi pesanan dan perubahan status akun akan muncul di halaman ini.',
                '/public/provider/pesanan.php',
                'Lihat pesanan'
            );
            break;
        case 'reviews':
            provider_render_empty(
                'Belum ada ulasan',
                'Ulasan akan tampil setelah pelanggan menyelesaikan dan menilai pekerjaan.',
                '/public/provider/layanan.php',
                'Lihat layanan'
            );
            break;
        case 'settings':
            provider_render_settings();
            break;
        case 'empty':
            provider_render_empty(
                $config['empty_title'],
                $config['empty_description'],
                $config['empty_link'],
                $config['empty_link_text']
            );
            break;
    }

    page_end();
}

function provider_render_dashboard(PDO $pdo): void
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $monthStart = new DateTimeImmutable('first day of this month 00:00:00');
    $nextMonth = $monthStart->modify('+1 month');
    $statement = $pdo->prepare(
        'SELECT
            (SELECT COUNT(*) FROM services WHERE provider_id = ? AND status = \'active\') AS services,
            (SELECT COUNT(*) FROM orders WHERE provider_id = ? AND status = \'waiting_provider\') AS pending,
            (SELECT COUNT(*) FROM orders WHERE provider_id = ? AND status IN (\'accepted\', \'in_progress\')) AS active,
            (SELECT COUNT(*) FROM orders WHERE provider_id = ? AND status = \'completed\' AND created_at >= ? AND created_at < ?) AS completed_count,
            (SELECT COALESCE(SUM(total), 0) FROM orders WHERE provider_id = ? AND status = \'completed\' AND created_at >= ? AND created_at < ?) AS completed_value'
    );
    $monthStartValue = $monthStart->format('Y-m-d H:i:s');
    $nextMonthValue = $nextMonth->format('Y-m-d H:i:s');
    $statement->execute([
        $providerId,
        $providerId,
        $providerId,
        $providerId,
        $monthStartValue,
        $nextMonthValue,
        $providerId,
        $monthStartValue,
        $nextMonthValue,
    ]);
    $summary = $statement->fetch();
    $status = provider_account_status($pdo);
    $verification = provider_dashboard_verification_content($status);
    $profileQuery = $pdo->prepare(
        'SELECT business_name, business_image_path, phone, location
         FROM users
         WHERE id = ? AND role = \'provider\'
         LIMIT 1'
    );
    $profileQuery->execute([$providerId]);
    $profile = $profileQuery->fetch() ?: ['business_name' => '', 'phone' => '', 'location' => ''];
    $profileImageUrl = provider_business_image_url($profile['business_image_path'] ?? null);
    $profileFields = [
        ['label' => 'Nama usaha', 'value' => (string) ($profile['business_name'] ?? '')],
        ['label' => 'Foto usaha', 'value' => $profileImageUrl !== null ? 'Sudah ditambahkan' : ''],
        ['label' => 'Nomor telepon', 'value' => (string) ($profile['phone'] ?? '')],
        ['label' => 'Area layanan', 'value' => (string) ($profile['location'] ?? '')],
    ];
    $completedProfileFields = count(array_filter(
        $profileFields,
        static fn (array $field): bool => trim($field['value']) !== ''
    ));
    $profileCompletion = (int) round(($completedProfileFields / count($profileFields)) * 100);
    $orderCounts = provider_order_status_counts($pdo, $providerId);
    ?>
    <section class="provider-dashboard-hero" data-reveal>
        <div>
            <span class="provider-kicker">DASHBOARD PROVIDER</span>
            <h2>Halo, <?= e(current_user()['name'] ?? 'Mitra') ?></h2>
            <p>Pantau pesanan dan layananmu dari satu tempat.</p>
        </div>
        <div class="provider-dashboard-hero-actions">
            <a class="provider-status-pill provider-status-pill--<?= e($status) ?>" href="/public/provider/status-verifikasi.php">
                <?= e(provider_status_label($status)) ?>
            </a>
            <a class="provider-button provider-button-light" href="/public/provider/tambah-layanan.php">
                <?= (int) $summary['services'] > 0 ? 'Tambah layanan' : 'Tambah layanan pertama' ?>
            </a>
        </div>
    </section>

    <section class="provider-summary-grid" aria-label="Ringkasan aktivitas">
        <a class="provider-summary-card" href="/public/provider/layanan.php">
            <span>Layanan aktif<small>Saat ini</small></span><strong><?= (int) $summary['services'] ?></strong>
        </a>
        <a class="provider-summary-card" href="/public/provider/pesanan.php?status=waiting_provider">
            <span>Pesanan baru<small>Menunggu tanggapan</small></span><strong><?= (int) $summary['pending'] ?></strong>
        </a>
        <a class="provider-summary-card" href="/public/provider/pesanan.php">
            <span>Pekerjaan aktif<small>Saat ini</small></span><strong><?= (int) $summary['active'] ?></strong>
        </a>
        <div class="provider-summary-card provider-summary-card-income">
            <span>Nilai pesanan selesai<small>Pesanan dibuat bulan ini · <?= (int) $summary['completed_count'] ?> pekerjaan</small></span>
            <strong>Rp<?= e(number_format((float) $summary['completed_value'], 0, ',', '.')) ?></strong>
            <small class="provider-summary-footnote">Nilai pesanan, bukan pencairan bersih.</small>
        </div>
    </section>

    <section class="provider-verification-summary provider-verification-summary--<?= e($status) ?>" data-reveal>
        <div class="provider-verification-summary-copy">
            <span class="provider-kicker">STATUS VERIFIKASI</span>
            <h2><?= e($verification['title']) ?></h2>
            <p><?= e($verification['description']) ?></p>
        </div>
        <div class="provider-verification-summary-progress">
            <div class="provider-verification-progress" aria-hidden="true">
                <?php for ($step = 1; $step <= 3; $step++): ?>
                    <span class="<?= $step < $verification['step'] ? 'is-complete' : ($step === $verification['step'] ? 'is-current' : '') ?>"></span>
                <?php endfor; ?>
            </div>
            <small>Tahap <?= (int) $verification['step'] ?> dari 3 · <?= e($verification['step_label']) ?></small>
            <a class="provider-button provider-button-outline" href="<?= e($verification['href']) ?>"><?= e($verification['action']) ?></a>
        </div>
    </section>

    <section class="provider-panel provider-profile-summary" data-reveal>
        <div class="provider-panel-heading">
            <div class="provider-profile-heading-group">
                <div class="provider-business-avatar">
                    <?php if ($profileImageUrl !== null): ?>
                        <img src="<?= e($profileImageUrl) ?>" alt="Foto <?= e($profile['business_name'] ?: 'usaha') ?>">
                    <?php else: ?>
                        <span aria-hidden="true">JK</span>
                    <?php endif; ?>
                </div>
                <div>
                    <span class="provider-kicker">PROFIL USAHA</span>
                    <h2>Kelengkapan profil</h2>
                </div>
            </div>
            <strong class="provider-profile-score"><?= $completedProfileFields ?>/<?= count($profileFields) ?> lengkap</strong>
        </div>
        <div class="provider-profile-progress" role="progressbar" aria-label="Kelengkapan profil usaha" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= $profileCompletion ?>">
            <span style="width: <?= $profileCompletion ?>%"></span>
        </div>
        <div class="provider-profile-details">
            <?php foreach ($profileFields as $field): ?>
                <?php $isComplete = trim($field['value']) !== ''; ?>
                <div class="<?= $isComplete ? 'is-complete' : 'is-incomplete' ?>">
                    <span><?= e($field['label']) ?></span>
                    <strong><?= $isComplete ? e($field['value']) : 'Belum diisi' ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
        <a class="provider-inline-link" href="/public/provider/profil.php">Perbarui profil usaha <span aria-hidden="true">→</span></a>
    </section>

    <section class="provider-panel provider-order-workflow" data-reveal>
        <div class="provider-panel-heading">
            <div>
                <span class="provider-kicker">ALUR PESANAN</span>
                <h2>Pantau setiap tahap</h2>
            </div>
            <a class="provider-inline-link" href="/public/provider/pesanan.php">Semua pesanan <span aria-hidden="true">→</span></a>
        </div>
        <div class="provider-order-workflow-grid">
            <?php foreach (provider_order_status_filters() as $filter => $label): ?>
                <?php if ($filter === 'all'): ?>
                    <?php continue; ?>
                <?php endif; ?>
                <a href="/public/provider/pesanan.php?status=<?= e($filter) ?>">
                    <span><?= e($label) ?></span>
                    <strong><?= (int) ($orderCounts[$filter] ?? 0) ?></strong>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="provider-recent-section" data-reveal>
        <div class="provider-panel-heading provider-recent-heading">
            <div>
                <span class="provider-kicker">AKTIVITAS TERBARU</span>
                <h2>Pesanan terbaru</h2>
            </div>
            <a class="provider-inline-link" href="/public/provider/pesanan.php">Lihat semua <span aria-hidden="true">→</span></a>
        </div>
        <?php
        provider_render_orders($pdo, false, 3, false, [
            'status' => $status,
            'active_services' => (int) $summary['services'],
        ]);
        ?>
    </section>

    <section class="provider-panel" data-reveal>
        <div class="provider-panel-heading">
            <div>
                <span class="provider-kicker">AKSES CEPAT</span>
                <h2>Kelola usaha</h2>
            </div>
        </div>
        <div class="provider-link-list">
            <a href="/public/provider/pesanan.php"><span class="provider-link-icon">01</span><span><strong>Pesanan masuk</strong><small>Tinjau permintaan dan pekerjaan aktif</small></span><span aria-hidden="true">›</span></a>
            <a href="/public/provider/layanan.php"><span class="provider-link-icon">02</span><span><strong>Layanan jasa</strong><small>Atur jenis layanan dan informasi harga</small></span><span aria-hidden="true">›</span></a>
            <a href="/public/provider/profil.php"><span class="provider-link-icon">03</span><span><strong>Profil usaha</strong><small>Perbarui nama, kontak, dan area layanan</small></span><span aria-hidden="true">›</span></a>
            <a href="/public/provider/pendapatan.php"><span class="provider-link-icon">04</span><span><strong>Pendapatan</strong><small>Lihat ringkasan transaksi dan pencairan</small></span><span aria-hidden="true">›</span></a>
        </div>
    </section>
    <?php
}

function provider_dashboard_verification_content(string $status): array
{
    return [
        'not_applied' => [
            'title' => 'Verifikasi belum diajukan',
            'description' => 'Lengkapi pengajuan verifikasi agar layanan dapat diaktifkan dan ditampilkan kepada pelanggan.',
            'step' => 1,
            'step_label' => 'Ajukan verifikasi',
            'href' => '/public/provider/verifikasi.php',
            'action' => 'Mulai verifikasi',
        ],
        'pending' => [
            'title' => 'Pengajuan sedang ditinjau',
            'description' => 'Admin sedang memeriksa pengajuan akun. Saat ini belum ada estimasi waktu pemeriksaan.',
            'step' => 2,
            'step_label' => 'Pemeriksaan Admin',
            'href' => '/public/provider/status-verifikasi.php',
            'action' => 'Lihat status',
        ],
        'approved' => [
            'title' => 'Akun Provider terverifikasi',
            'description' => 'Akunmu sudah disetujui. Layanan yang aktif dapat ditampilkan kepada pelanggan.',
            'step' => 3,
            'step_label' => 'Selesai',
            'href' => '/public/provider/status-verifikasi.php',
            'action' => 'Lihat status',
        ],
        'rejected' => [
            'title' => 'Pengajuan perlu ditinjau',
            'description' => 'Periksa status pengajuan dan hubungi Admin untuk mengetahui data yang perlu diperbaiki.',
            'step' => 2,
            'step_label' => 'Perlu perbaikan',
            'href' => '/public/provider/status-verifikasi.php',
            'action' => 'Periksa pengajuan',
        ],
    ][$status] ?? [
        'title' => 'Status verifikasi tidak tersedia',
        'description' => 'Periksa kembali status akun atau hubungi Admin.',
        'step' => 1,
        'step_label' => 'Periksa status',
        'href' => '/public/provider/status-verifikasi.php',
        'action' => 'Lihat status',
    ];
}

function provider_order_status_filters(): array
{
    return [
        'all' => 'Semua',
        'waiting_provider' => 'Baru',
        'accepted' => 'Disetujui',
        'in_progress' => 'Dikerjakan',
        'completed' => 'Selesai',
        'closed' => 'Ditolak / batal',
    ];
}

function provider_order_status_counts(PDO $pdo, int $providerId): array
{
    $counts = [
        'waiting_provider' => 0,
        'accepted' => 0,
        'in_progress' => 0,
        'completed' => 0,
        'closed' => 0,
    ];
    $statement = $pdo->prepare(
        'SELECT status, COUNT(*) AS total
         FROM orders
         WHERE provider_id = ?
         GROUP BY status'
    );
    $statement->execute([$providerId]);
    foreach ($statement->fetchAll() as $row) {
        $status = (string) $row['status'];
        if (array_key_exists($status, $counts)) {
            $counts[$status] = (int) $row['total'];
        } elseif (in_array($status, ['rejected', 'cancelled'], true)) {
            $counts['closed'] += (int) $row['total'];
        }
    }

    return $counts;
}

function provider_render_dashboard_orders_empty(array $context): void
{
    $status = is_string($context['status'] ?? null) ? $context['status'] : 'not_applied';
    $activeServices = (int) ($context['active_services'] ?? 0);

    if ($status === 'not_applied') {
        provider_render_empty(
            'Selesaikan verifikasi akun',
            'Ajukan verifikasi agar layanan bisa diaktifkan. Kamu juga dapat menyiapkan layanan sebagai draf.',
            '/public/provider/verifikasi.php',
            'Mulai verifikasi'
        );
        return;
    }
    if ($status === 'pending') {
        provider_render_empty(
            'Verifikasi sedang diproses',
            'Sambil menunggu pemeriksaan Admin, siapkan informasi layanan sebagai draf.',
            '/public/provider/tambah-layanan.php',
            'Siapkan layanan'
        );
        return;
    }
    if ($status === 'rejected') {
        provider_render_empty(
            'Periksa pengajuan verifikasi',
            'Perbarui data yang diminta Admin agar layanan dapat diaktifkan.',
            '/public/provider/status-verifikasi.php',
            'Lihat status'
        );
        return;
    }
    if ($activeServices === 0) {
        provider_render_empty(
            'Tambahkan layanan pertamamu',
            'Lengkapi nama usaha, kategori, deskripsi, dan harga supaya pelanggan mengetahui jasa yang kamu tawarkan.',
            '/public/provider/tambah-layanan.php',
            'Tambah layanan'
        );
        return;
    }

    provider_render_empty(
        'Belum ada pesanan masuk',
        'Pastikan area layanan dan informasi kontak usaha sudah lengkap agar pelanggan lebih mudah menemukan dan menghubungimu.',
        '/public/provider/profil.php',
        'Lengkapi profil usaha'
    );
}

function provider_order_action_label(string $status): string
{
    return [
        'waiting_provider' => 'Tinjau permintaan',
        'accepted' => 'Lihat tahap pekerjaan',
        'in_progress' => 'Pantau progres',
        'completed' => 'Lihat ringkasan pekerjaan',
        'rejected' => 'Lihat detail pesanan',
        'cancelled' => 'Lihat detail pesanan',
    ][$status] ?? 'Lihat detail pesanan';
}

function provider_order_action_href(string $status, int $orderId): string
{
    $path = in_array($status, ['accepted', 'in_progress'], true)
        ? '/public/provider/progres-pekerjaan.php'
        : '/public/provider/detail-pesanan.php';

    return $path . '?id=' . $orderId;
}

function provider_business_image_url(mixed $path): ?string
{
    if (
        !is_string($path)
        || preg_match('#^/assets/uploads/providers/[1-9][0-9]*-[a-f0-9]{32}\.(jpg|png|webp)$#D', $path) !== 1
    ) {
        return null;
    }

    $filePath = dirname(__DIR__) . '/assets/uploads/providers/' . basename($path);
    return is_file($filePath) ? $path : null;
}

function provider_store_business_image(array $upload, int $providerId): array
{
    $uploadError = $upload['error'] ?? null;
    if (!is_int($uploadError)) {
        return ['path' => null, 'error' => 'Data foto tidak valid. Pilih ulang foto lalu coba kembali.'];
    }
    if ($uploadError === UPLOAD_ERR_NO_FILE) {
        return ['path' => null, 'error' => null];
    }
    if ($uploadError !== UPLOAD_ERR_OK) {
        return [
            'path' => null,
            'error' => in_array($uploadError, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'Ukuran foto maksimal 2 MB.'
                : 'Foto belum berhasil diunggah. Pilih ulang file lalu coba kembali.',
        ];
    }

    $temporaryPath = $upload['tmp_name'] ?? null;
    $fileSize = $upload['size'] ?? null;
    if (
        !is_string($temporaryPath)
        || !is_uploaded_file($temporaryPath)
        || !is_int($fileSize)
        || $fileSize < 1
        || $fileSize > 2 * 1024 * 1024
    ) {
        return ['path' => null, 'error' => 'Foto harus berukuran maksimal 2 MB dan berhasil diunggah.'];
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    if ($fileInfo === false) {
        return ['path' => null, 'error' => 'Pemeriksaan format foto tidak tersedia di server.'];
    }
    $mimeType = finfo_file($fileInfo, $temporaryPath);
    finfo_close($fileInfo);
    $imageInfo = getimagesize($temporaryPath);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (
        !is_string($mimeType)
        || !isset($extensions[$mimeType])
        || !is_array($imageInfo)
        || ($imageInfo['mime'] ?? null) !== $mimeType
    ) {
        return ['path' => null, 'error' => 'Format foto harus JPG, PNG, atau WebP yang valid.'];
    }
    if (
        !isset($imageInfo[0], $imageInfo[1])
        || $imageInfo[0] < 1
        || $imageInfo[1] < 1
        || $imageInfo[0] > 5000
        || $imageInfo[1] > 5000
        || $imageInfo[0] * $imageInfo[1] > 20000000
    ) {
        return ['path' => null, 'error' => 'Resolusi foto terlalu besar. Gunakan gambar maksimal 20 megapiksel.'];
    }

    $directory = dirname(__DIR__) . '/assets/uploads/providers';
    if (!is_dir($directory) || !is_writable($directory)) {
        return ['path' => null, 'error' => 'Folder penyimpanan foto tidak dapat ditulisi. Periksa izin folder aplikasi.'];
    }

    $filename = $providerId . '-' . bin2hex(random_bytes(16)) . '.' . $extensions[$mimeType];
    if (!move_uploaded_file($temporaryPath, $directory . DIRECTORY_SEPARATOR . $filename)) {
        error_log('Unable to move uploaded Provider business image.');
        return ['path' => null, 'error' => 'Foto belum dapat disimpan. Coba kembali atau periksa izin folder aplikasi.'];
    }

    return ['path' => '/assets/uploads/providers/' . $filename, 'error' => null];
}

function provider_delete_business_image(string $path, int $providerId): void
{
    $safePath = provider_business_image_url($path);
    if ($safePath === null || !str_starts_with(basename($safePath), $providerId . '-')) {
        return;
    }

    $filePath = dirname(__DIR__) . '/assets/uploads/providers/' . basename($safePath);
    if (is_file($filePath) && !unlink($filePath)) {
        error_log('Unable to remove previous Provider business image.');
    }
}

function provider_render_orders(
    PDO $pdo,
    bool $pendingOnly,
    int $limit = 30,
    bool $showFilters = false,
    ?array $dashboardContext = null
): void
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $statusFilters = provider_order_status_filters();
    $selectedFilter = 'all';
    if ($showFilters) {
        $rawFilter = $_GET['status'] ?? 'all';
        if (is_string($rawFilter) && isset($statusFilters[$rawFilter])) {
            $selectedFilter = $rawFilter;
        }
    }

    if ($showFilters) {
        $orderCounts = provider_order_status_counts($pdo, $providerId);
        $orderCounts['all'] = array_sum($orderCounts);
        ?>
        <nav class="provider-order-filters" aria-label="Filter pesanan">
            <?php foreach ($statusFilters as $filter => $label): ?>
                <a
                    href="/public/provider/pesanan.php<?= $filter === 'all' ? '' : '?status=' . rawurlencode($filter) ?>"
                    class="<?= $selectedFilter === $filter ? 'is-active' : '' ?>"
                    <?= $selectedFilter === $filter ? 'aria-current="page"' : '' ?>
                ><?= e($label) ?><span><?= (int) ($orderCounts[$filter] ?? 0) ?></span></a>
            <?php endforeach; ?>
        </nav>
        <?php
    }

    $sql = 'SELECT o.id, o.status, o.total, o.created_at, s.title AS service_title, c.name AS customer_name,
                   c.location AS customer_location, category.name AS category_name
            FROM orders o
            JOIN services s ON s.id = o.service_id
            JOIN users c ON c.id = o.customer_id
            LEFT JOIN categories category ON category.id = s.category_id
            WHERE o.provider_id = ?';
    if ($pendingOnly) {
        $sql .= ' AND o.status = \'waiting_provider\'';
    } elseif ($showFilters && $selectedFilter === 'closed') {
        $sql .= ' AND o.status IN (\'rejected\', \'cancelled\')';
    } elseif ($showFilters && $selectedFilter !== 'all') {
        $sql .= ' AND o.status = ?';
    }
    $sql .= ' ORDER BY o.created_at DESC LIMIT ' . max(1, min(30, $limit));
    $statement = $pdo->prepare($sql);
    $parameters = [$providerId];
    if ($showFilters && $selectedFilter !== 'all' && $selectedFilter !== 'closed') {
        $parameters[] = $selectedFilter;
    }
    $statement->execute($parameters);
    $orders = $statement->fetchAll();

    if (!$orders) {
        if (is_array($dashboardContext)) {
            provider_render_dashboard_orders_empty($dashboardContext);
        } elseif ($showFilters && $selectedFilter !== 'all') {
            $emptyFilterLabel = strtolower($statusFilters[$selectedFilter]);
            provider_render_empty(
                'Belum ada pesanan ' . $emptyFilterLabel,
                'Pesanan akan muncul di bagian ini saat ada perubahan pada tahap tersebut.',
                null,
                null
            );
        } else {
            $emptyTitle = $pendingOnly ? 'Belum ada pesanan baru' : 'Belum ada pesanan';
            $emptyDescription = $pendingOnly
                ? 'Permintaan baru dari pelanggan akan tampil di sini.'
                : 'Pesanan yang masuk, sedang dikerjakan, atau selesai akan tampil di sini.';
            provider_render_empty($emptyTitle, $emptyDescription, '/public/provider/tambah-layanan.php', 'Tambah layanan');
        }
        return;
    }
    ?>
    <section class="provider-list" aria-label="Daftar pesanan">
        <?php foreach ($orders as $order): ?>
            <article class="provider-order-card">
                <div class="provider-order-avatar" aria-hidden="true"><?= provider_category_icon_markup($order['category_name'] ?? '') ?></div>
                <div class="provider-order-content">
                    <div class="provider-order-heading">
                        <h2><?= e($order['service_title']) ?></h2>
                        <span class="provider-order-status provider-order-status--<?= e(provider_order_status_class($order['status'])) ?>"><?= e(provider_order_status_label($order['status'])) ?></span>
                    </div>
                    <p><?= e($order['customer_name']) ?><?= $order['customer_location'] ? ' · ' . e($order['customer_location']) : '' ?></p>
                    <div class="provider-order-meta">
                        <span><?= e(date('d M Y', strtotime($order['created_at']))) ?></span>
                        <strong>Rp<?= e(number_format((float) $order['total'], 0, ',', '.')) ?></strong>
                    </div>
                    <a class="provider-inline-link" href="<?= e(provider_order_action_href($order['status'], (int) $order['id'])) ?>"><?= e(provider_order_action_label($order['status'])) ?> <span aria-hidden="true">→</span></a>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
    <?php
}

function provider_render_order_detail(PDO $pdo): void
{
    $orderId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$orderId) {
        provider_render_empty(
            'Pilih pesanan untuk dilihat',
            'Buka detail dari salah satu pesanan masuk atau pekerjaan aktif.',
            '/public/provider/pesanan.php',
            'Kembali ke pesanan'
        );
        return;
    }

    $providerId = (int) (current_user()['id'] ?? 0);
    $statement = $pdo->prepare(
        'SELECT o.id, o.status, o.total, o.created_at, s.title AS service_title, s.description AS service_description,
                category.name AS category_name,
                c.name AS customer_name, c.phone AS customer_phone, c.location AS customer_location
         FROM orders o
         JOIN services s ON s.id = o.service_id
         JOIN users c ON c.id = o.customer_id
         LEFT JOIN categories category ON category.id = s.category_id
         WHERE o.id = ? AND o.provider_id = ?
         LIMIT 1'
    );
    $statement->execute([$orderId, $providerId]);
    $order = $statement->fetch();

    if (!$order) {
        provider_render_empty(
            'Pesanan tidak ditemukan',
            'Pesanan mungkin sudah tidak tersedia atau bukan bagian dari akun Provider ini.',
            '/public/provider/pesanan.php',
            'Kembali ke pesanan'
        );
        return;
    }
    ?>
    <article class="provider-panel provider-order-detail" data-reveal>
        <div class="provider-detail-heading">
            <div class="provider-order-avatar" aria-hidden="true"><?= provider_category_icon_markup($order['category_name'] ?? '') ?></div>
            <div>
                <h2><?= e($order['service_title']) ?></h2>
                <span class="provider-order-status provider-order-status--<?= e(provider_order_status_class($order['status'])) ?>"><?= e(provider_order_status_label($order['status'])) ?></span>
            </div>
        </div>
        <dl class="provider-detail-list">
            <div><dt>Nomor pesanan</dt><dd>#<?= (int) $order['id'] ?></dd></div>
            <div><dt>Pelanggan</dt><dd><?= e($order['customer_name']) ?></dd></div>
            <div><dt>Telepon</dt><dd><?= e($order['customer_phone'] ?: 'Belum tersedia') ?></dd></div>
            <div><dt>Lokasi</dt><dd><?= e($order['customer_location'] ?: 'Belum tersedia') ?></dd></div>
            <div><dt>Tanggal</dt><dd><?= e(date('d M Y, H:i', strtotime($order['created_at']))) ?></dd></div>
            <div><dt>Harga</dt><dd>Rp<?= e(number_format((float) $order['total'], 0, ',', '.')) ?></dd></div>
        </dl>
        <?php if ($order['service_description']): ?>
            <div class="provider-description">
                <h3>Catatan layanan</h3>
                <p><?= nl2br(e($order['service_description'])) ?></p>
            </div>
        <?php endif; ?>
        <a class="provider-button provider-button-outline" href="/public/provider/chat.php">Chat dengan pelanggan</a>
    </article>
    <?php
}

function provider_render_services(PDO $pdo): void
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $statement = $pdo->prepare(
        'SELECT s.id, s.title, s.description, s.base_price, s.status, c.name AS category_name,
                provider.business_name, provider.name AS provider_name
         FROM services s
         JOIN users provider ON provider.id = s.provider_id
         LEFT JOIN categories c ON c.id = s.category_id
         WHERE s.provider_id = ?
         ORDER BY s.created_at DESC'
    );
    $statement->execute([$providerId]);
    $services = $statement->fetchAll();
    $notice = $_SESSION['provider_service_notice'] ?? '';
    unset($_SESSION['provider_service_notice']);
    if (is_string($notice) && $notice !== '') {
        echo '<div class="provider-notice" role="status">' . e($notice) . '</div>';
    }
    ?>
    <div class="provider-list-toolbar">
        <span><?= count($services) ?> layanan</span>
        <a class="provider-button provider-button-primary" href="/public/provider/tambah-layanan.php">+ Tambah layanan</a>
    </div>
    <?php if (!$services): ?>
        <?php provider_render_empty('Belum ada layanan', 'Tambahkan layanan agar informasi jasa dan harga yang ditawarkan dapat dikelola.', '/public/provider/tambah-layanan.php', 'Tambah layanan'); ?>
    <?php else: ?>
        <section class="provider-list" aria-label="Daftar layanan">
            <?php foreach ($services as $service): ?>
                <article class="provider-service-card">
                    <div class="provider-service-image" aria-hidden="true"><?= provider_category_icon_markup($service['category_name'] ?? '') ?></div>
                    <div class="provider-service-content">
                        <div class="provider-order-heading">
                            <h2><?= e($service['title']) ?></h2>
                            <span class="provider-order-status provider-order-status--<?= e(provider_service_status_class($service['status'])) ?>"><?= e(provider_service_status_label($service['status'])) ?></span>
                        </div>
                        <p class="provider-service-business"><?= e($service['business_name'] ?: $service['provider_name']) ?></p>
                        <p><?= e($service['category_name'] ?: 'Kategori belum dipilih') ?></p>
                        <strong>Rp<?= e(number_format((float) $service['base_price'], 0, ',', '.')) ?></strong>
                        <a class="provider-inline-link" href="/public/provider/edit-layanan.php?id=<?= (int) $service['id'] ?>">Lihat informasi <span aria-hidden="true">→</span></a>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php endif; ?>
    <?php
}

function provider_render_verification(PDO $pdo, bool $statusOnly): void
{
    $status = provider_account_status($pdo);
    if ($statusOnly || in_array($status, ['pending', 'approved', 'rejected'], true)) {
        provider_render_verification_status($status);
        return;
    }
    ?>
    <section class="provider-panel provider-upload-preview" data-reveal>
        <div class="provider-upload-row"><span class="provider-link-icon">01</span><span><strong>Foto KTP</strong><small>Identitas diri Provider</small></span><span>Belum diunggah</span></div>
        <div class="provider-upload-row"><span class="provider-link-icon">02</span><span><strong>Dokumen pendukung</strong><small>Dokumen usaha (opsional)</small></span><span>Opsional</span></div>
        <div class="provider-upload-placeholder"><span aria-hidden="true">+</span><strong>Pilih dokumen</strong><small>Area unggah dokumen</small></div>
        <div class="provider-notice">Pengunggahan dokumen belum diaktifkan. Akun belum menerima berkas dari halaman ini.</div>
        <a class="provider-button provider-button-outline" href="/public/provider/status-verifikasi.php">Lihat status verifikasi</a>
    </section>
    <?php
}

function provider_render_verification_status(string $status): void
{
    $content = [
        'pending' => ['Sedang diverifikasi', 'Data Anda sedang diperiksa oleh Admin. Status akan diperbarui setelah proses pemeriksaan selesai.', 'Menunggu pemeriksaan'],
        'approved' => ['Akun disetujui', 'Akun Provider sudah lolos verifikasi dan dapat melanjutkan pengelolaan layanan.', 'Terverifikasi'],
        'rejected' => ['Perlu perbaikan data', 'Pengajuan belum disetujui. Silakan hubungi Admin untuk mengetahui bagian yang perlu diperbaiki.', 'Perlu ditinjau'],
        'not_applied' => ['Lengkapi verifikasi', 'Kirimkan dokumen yang diperlukan agar akun Provider dapat diperiksa oleh Admin.', 'Belum diajukan'],
    ][$status] ?? ['Status tidak tersedia', 'Status verifikasi akun belum dapat ditampilkan.', 'Tidak diketahui'];
    ?>
    <section class="provider-verification-card" data-reveal>
        <div class="provider-verification-icon" aria-hidden="true"><?= $status === 'approved' ? '✓' : '◷' ?></div>
        <span class="provider-kicker"><?= e($content[2]) ?></span>
        <h2><?= e($content[0]) ?></h2>
        <p><?= e($content[1]) ?></p>
        <?php if ($status === 'not_applied'): ?>
            <a class="provider-button provider-button-primary" href="/public/provider/verifikasi.php">Mulai verifikasi</a>
        <?php else: ?>
            <a class="provider-button provider-button-outline" href="/public/provider/dashboard.php">Kembali ke beranda</a>
        <?php endif; ?>
    </section>
    <?php
}

function provider_account_status(PDO $pdo): string
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $statement = $pdo->prepare('SELECT provider_status FROM users WHERE id = ? AND role = \'provider\' LIMIT 1');
    $statement->execute([$providerId]);
    $status = $statement->fetchColumn();

    return is_string($status) ? $status : 'not_applied';
}

function provider_process_service_form(PDO $pdo, bool $editing): ?array
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $serviceId = null;
    if ($editing) {
        $rawServiceId = $_GET['id'] ?? '';
        $serviceId = is_string($rawServiceId) && ctype_digit($rawServiceId) ? (int) $rawServiceId : 0;
        if ($serviceId < 1) {
            return ['error' => 'Layanan yang ingin diperbarui tidak valid.', 'values' => []];
        }

        $serviceQuery = $pdo->prepare('SELECT id FROM services WHERE id = ? AND provider_id = ? LIMIT 1');
        $serviceQuery->execute([$serviceId, $providerId]);
        if (!$serviceQuery->fetchColumn()) {
            return ['error' => 'Layanan tidak ditemukan atau bukan milik akun Anda.', 'values' => []];
        }
    }

    $fieldNames = ['business_name', 'category_id', 'title', 'description', 'base_price'];
    $values = [];
    foreach ($fieldNames as $fieldName) {
        $value = $_POST[$fieldName] ?? '';
        if (!is_string($value)) {
            return ['error' => 'Data formulir tidak valid. Periksa kembali isian Anda.', 'values' => []];
        }
        $values[$fieldName] = trim($value);
    }

    $csrfToken = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['provider_service_csrf'] ?? '';
    if (
        !is_string($csrfToken)
        || !is_string($sessionToken)
        || $sessionToken === ''
        || !hash_equals($sessionToken, $csrfToken)
    ) {
        return ['error' => 'Sesi formulir tidak valid. Muat ulang halaman lalu coba kembali.', 'values' => $values];
    }

    $businessName = $values['business_name'];
    $title = $values['title'];
    $description = $values['description'];
    $rawCategoryId = $values['category_id'];
    $rawPrice = $values['base_price'];
    if ($businessName === '' || !preg_match('/^.{1,150}$/us', $businessName)) {
        return ['error' => 'Nama usaha wajib diisi dan maksimal 150 karakter.', 'values' => $values];
    }
    if ($title === '' || !preg_match('/^.{1,180}$/us', $title)) {
        return ['error' => 'Nama layanan wajib diisi dan maksimal 180 karakter.', 'values' => $values];
    }
    if ($description === '' || !preg_match('/^[\s\S]{1,2000}$/u', $description)) {
        return ['error' => 'Deskripsi layanan wajib diisi dan maksimal 2.000 karakter.', 'values' => $values];
    }
    if (!ctype_digit($rawCategoryId) || (int) $rawCategoryId < 1) {
        return ['error' => 'Pilih salah satu kategori layanan yang tersedia.', 'values' => $values];
    }
    if (!preg_match('/^\d{1,12}(?:\.\d{1,2})?$/D', $rawPrice) || (float) $rawPrice <= 0) {
        return ['error' => 'Harga harus berupa angka lebih besar dari nol.', 'values' => $values];
    }

    $categoryQuery = $pdo->prepare('SELECT id FROM categories WHERE id = ? LIMIT 1');
    $categoryQuery->execute([(int) $rawCategoryId]);
    if (!$categoryQuery->fetchColumn()) {
        return ['error' => 'Kategori yang dipilih tidak tersedia. Muat ulang halaman dan pilih kategori lain.', 'values' => $values];
    }

    $providerQuery = $pdo->prepare('SELECT provider_status FROM users WHERE id = ? AND role = \'provider\' LIMIT 1');
    $providerQuery->execute([$providerId]);
    $providerStatus = $providerQuery->fetchColumn();
    if (!is_string($providerStatus)) {
        return ['error' => 'Akun Provider tidak ditemukan. Silakan masuk kembali.', 'values' => $values];
    }

    try {
        $pdo->beginTransaction();
        $businessUpdate = $pdo->prepare('UPDATE users SET business_name = ? WHERE id = ? AND role = \'provider\'');
        $businessUpdate->execute([$businessName, $providerId]);

        if ($editing) {
            $serviceUpdate = $pdo->prepare(
                'UPDATE services
                 SET category_id = ?, title = ?, description = ?, base_price = ?
                 WHERE id = ? AND provider_id = ?'
            );
            $serviceUpdate->execute([
                (int) $rawCategoryId,
                $title,
                $description,
                $rawPrice,
                $serviceId,
                $providerId,
            ]);
        } else {
            $status = $providerStatus === 'approved' ? 'active' : 'draft';
            $serviceInsert = $pdo->prepare(
                'INSERT INTO services(provider_id, category_id, title, description, base_price, status)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $serviceInsert->execute([
                $providerId,
                (int) $rawCategoryId,
                $title,
                $description,
                $rawPrice,
                $status,
            ]);
        }

        $pdo->commit();
    } catch (PDOException $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Unable to save Provider service: ' . $exception->getMessage());
        return ['error' => 'Layanan belum dapat disimpan. Periksa koneksi database lalu coba kembali.', 'values' => $values];
    }

    $_SESSION['provider_service_notice'] = $editing
        ? 'Perubahan layanan berhasil disimpan.'
        : ($providerStatus === 'approved'
            ? 'Layanan berhasil ditambahkan.'
            : 'Layanan berhasil disimpan sebagai draf sambil menunggu verifikasi akun.');
    header('Location: /public/provider/layanan.php');
    exit;
}

function provider_render_service_form(PDO $pdo, bool $editing, ?array $formState): void
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $providerQuery = $pdo->prepare('SELECT name, business_name, provider_status FROM users WHERE id = ? AND role = \'provider\' LIMIT 1');
    $providerQuery->execute([$providerId]);
    $provider = $providerQuery->fetch();
    if (!$provider) {
        provider_render_empty('Akun Provider tidak ditemukan', 'Silakan masuk kembali untuk mengelola layanan.', '/public/auth/login.php', 'Masuk');
        return;
    }

    $serviceId = null;
    $values = [
        'business_name' => (string) ($provider['business_name'] ?? ''),
        'category_id' => '',
        'title' => '',
        'description' => '',
        'base_price' => '',
    ];
    if ($editing) {
        $rawServiceId = $_GET['id'] ?? '';
        $serviceId = is_string($rawServiceId) && ctype_digit($rawServiceId) ? (int) $rawServiceId : 0;
        $serviceQuery = $pdo->prepare(
            'SELECT id, category_id, title, description, base_price
             FROM services
             WHERE id = ? AND provider_id = ?
             LIMIT 1'
        );
        $serviceQuery->execute([$serviceId, $providerId]);
        $service = $serviceQuery->fetch();
        if (!$service) {
            provider_render_empty('Layanan tidak ditemukan', 'Layanan mungkin sudah dihapus atau bukan milik akun Anda.', '/public/provider/layanan.php', 'Kembali ke layanan');
            return;
        }
        $values['category_id'] = (string) ($service['category_id'] ?? '');
        $values['title'] = (string) $service['title'];
        $values['description'] = (string) ($service['description'] ?? '');
        $price = (string) $service['base_price'];
        $values['base_price'] = strpos($price, '.') !== false
            ? rtrim(rtrim($price, '0'), '.')
            : $price;
    }

    if (is_array($formState)) {
        if (isset($formState['values']) && is_array($formState['values'])) {
            $values = array_merge($values, $formState['values']);
        }
    }
    if (empty($_SESSION['provider_service_csrf']) || !is_string($_SESSION['provider_service_csrf'])) {
        $_SESSION['provider_service_csrf'] = bin2hex(random_bytes(32));
    }

    $categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    $error = is_array($formState) && isset($formState['error']) && is_string($formState['error'])
        ? $formState['error']
        : '';
    $draftNotice = [
        'not_applied' => 'Akun belum mengajukan verifikasi. Layanan yang disimpan akan menjadi draf dan belum ditampilkan kepada pelanggan.',
        'pending' => 'Akun sedang menunggu verifikasi. Layanan yang disimpan akan menjadi draf dan belum ditampilkan kepada pelanggan.',
        'rejected' => 'Verifikasi akun perlu diperbaiki. Layanan yang disimpan akan menjadi draf sampai status akun disetujui.',
    ][$provider['provider_status']] ?? 'Layanan akan disimpan sebagai draf sampai akun Provider disetujui.';
    $action = $editing
        ? '/public/provider/edit-layanan.php?id=' . (int) $serviceId
        : '/public/provider/tambah-layanan.php';
    ?>
    <section class="provider-panel provider-form-panel" data-reveal>
        <?php if ($error !== ''): ?>
            <div class="provider-notice provider-notice-error" role="alert"><?= e($error) ?></div>
        <?php endif; ?>
        <?php if ($provider['provider_status'] !== 'approved'): ?>
            <div class="provider-notice" role="status"><?= e($draftNotice) ?></div>
        <?php endif; ?>
        <?php if (count($categories) !== 10): ?>
            <div class="provider-notice provider-notice-error" role="alert">Daftar kategori belum berisi 10 pilihan. Perbarui database dengan mengimpor ulang <code>database/schema.sql</code>.</div>
        <?php endif; ?>
        <form class="provider-service-form" method="post" action="<?= e($action) ?>">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['provider_service_csrf']) ?>">
            <div class="provider-form-field">
                <label for="service-business-name">Nama usaha</label>
                <input id="service-business-name" name="business_name" type="text" maxlength="150" value="<?= e($values['business_name']) ?>" autocomplete="organization" required>
            </div>
            <div class="provider-form-field">
                <label for="service-category">Kategori layanan</label>
                <select id="service-category" name="category_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= (int) $category['id'] ?>" <?= (string) $category['id'] === (string) $values['category_id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="provider-form-field">
                <label for="service-title">Nama layanan</label>
                <input id="service-title" name="title" type="text" maxlength="180" value="<?= e($values['title']) ?>" placeholder="Contoh: Servis AC rumah" required>
            </div>
            <div class="provider-form-field">
                <label for="service-description">Deskripsi layanan</label>
                <textarea id="service-description" name="description" rows="5" maxlength="2000" placeholder="Jelaskan layanan, keahlian, dan cakupan pekerjaan." required><?= e($values['description']) ?></textarea>
            </div>
            <div class="provider-form-field">
                <label for="service-price">Harga mulai dari</label>
                <div class="provider-price-input">
                    <span aria-hidden="true">Rp</span>
                    <input id="service-price" name="base_price" type="number" min="1" step="1" inputmode="numeric" value="<?= e($values['base_price']) ?>" placeholder="Contoh: 150000" required>
                </div>
            </div>
            <div class="provider-form-actions">
                <a class="provider-button provider-button-outline" href="/public/provider/layanan.php">Batal</a>
                <button class="provider-button provider-button-primary" type="submit"><?= $editing ? 'Simpan perubahan' : ($provider['provider_status'] === 'approved' ? 'Simpan layanan' : 'Simpan sebagai draf') ?></button>
            </div>
        </form>
    </section>
    <?php
}

function provider_render_material_form(): void
{
    ?>
    <section class="provider-panel provider-form-preview" data-reveal>
        <div class="provider-form-field"><span>Nama material</span><div>Masukkan nama barang</div></div>
        <div class="provider-form-grid">
            <div class="provider-form-field"><span>Jumlah</span><div>0</div></div>
            <div class="provider-form-field"><span>Harga satuan</span><div>Rp</div></div>
        </div>
        <div class="provider-form-field"><span>Alasan pembelian</span><div class="provider-form-textarea">Jelaskan kebutuhan material</div></div>
        <div class="provider-notice">Pengajuan biaya material belum tersimpan atau dikirimkan kepada pelanggan dari halaman ini.</div>
        <a class="provider-button provider-button-outline" href="/public/provider/riwayat-material.php">Lihat riwayat pengajuan</a>
    </section>
    <?php
}

function provider_render_work_progress(PDO $pdo): void
{
    $providerId = (int) (current_user()['id'] ?? 0);
    $orderId = null;
    if (array_key_exists('id', $_GET)) {
        $rawOrderId = $_GET['id'];
        if (!is_string($rawOrderId) || !ctype_digit($rawOrderId) || (int) $rawOrderId < 1) {
            provider_render_empty(
                'Nomor pesanan tidak valid',
                'Kembali ke daftar pesanan untuk memilih pekerjaan yang ingin dilihat.',
                '/public/provider/pesanan.php',
                'Lihat pesanan'
            );
            return;
        }
        $orderId = (int) $rawOrderId;
    }

    if ($orderId !== null) {
        $statement = $pdo->prepare(
            'SELECT id, status
             FROM orders
             WHERE id = ? AND provider_id = ? AND status IN (\'accepted\', \'in_progress\')
             LIMIT 1'
        );
        $statement->execute([$orderId, $providerId]);
    } else {
        $statement = $pdo->prepare(
            'SELECT id, status
             FROM orders
             WHERE provider_id = ? AND status IN (\'accepted\', \'in_progress\')
             ORDER BY created_at DESC
             LIMIT 1'
        );
        $statement->execute([$providerId]);
    }
    $order = $statement->fetch();

    if (!$order) {
        provider_render_empty(
            $orderId === null ? 'Belum ada pekerjaan aktif' : 'Pekerjaan tidak ditemukan',
            $orderId === null
                ? 'Pesanan yang sudah diterima akan tampil di sini untuk memulai dan memperbarui progres pekerjaan.'
                : 'Pesanan mungkin sudah selesai atau bukan bagian dari akun Provider ini.',
            '/public/provider/pesanan.php',
            'Lihat pesanan'
        );
        return;
    }
    ?>
    <section class="provider-panel provider-timeline" data-reveal>
        <div class="provider-timeline-step is-complete"><span>1</span><div><strong>Pesanan diterima</strong><small>Status pesanan sudah dikonfirmasi.</small></div></div>
        <div class="provider-timeline-step <?= $order['status'] === 'in_progress' ? 'is-current' : '' ?>"><span>2</span><div><strong>Sedang dikerjakan</strong><small>Progres pekerjaan akan ditampilkan kepada pelanggan.</small></div></div>
        <div class="provider-timeline-step"><span>3</span><div><strong>Pekerjaan selesai</strong><small>Menunggu konfirmasi pelanggan.</small></div></div>
        <div class="provider-notice">Pembaruan status pekerjaan belum dapat disimpan dari halaman ini.</div>
        <a class="provider-button provider-button-outline" href="/public/provider/detail-pesanan.php?id=<?= (int) $order['id'] ?>">Lihat detail pesanan</a>
    </section>
    <?php
}

function provider_render_settings(): void
{
    ?>
    <section class="provider-panel provider-link-list" data-reveal>
        <a href="/public/provider/profil.php"><span class="provider-link-icon">01</span><span><strong>Profil usaha</strong><small>Atur nama, kontak, dan area layanan</small></span><span aria-hidden="true">›</span></a>
        <a href="/public/provider/status-verifikasi.php"><span class="provider-link-icon">02</span><span><strong>Verifikasi akun</strong><small>Lihat status pemeriksaan data</small></span><span aria-hidden="true">›</span></a>
        <a href="/public/auth/logout.php"><span class="provider-link-icon">03</span><span><strong>Keluar</strong><small>Akhiri sesi akun Provider</small></span><span aria-hidden="true">›</span></a>
    </section>
    <?php
}

function provider_render_empty(
    string $title,
    string $description,
    ?string $href,
    ?string $linkText
): void {
    ?>
    <section class="provider-empty-card" data-reveal>
        <span class="provider-empty-icon" aria-hidden="true">⌁</span>
        <h2><?= e($title) ?></h2>
        <p><?= e($description) ?></p>
        <?php if ($href !== null && $linkText !== null): ?>
            <a class="provider-button provider-button-outline" href="<?= e($href) ?>"><?= e($linkText) ?></a>
        <?php endif; ?>
    </section>
    <?php
}

function provider_status_label(string $status): string
{
    return [
        'not_applied' => 'Belum verifikasi',
        'pending' => 'Menunggu verifikasi',
        'approved' => 'Terverifikasi',
        'rejected' => 'Perlu perbaikan',
    ][$status] ?? 'Status tidak tersedia';
}

function provider_order_status_label(string $status): string
{
    return [
        'waiting_provider' => 'Pesanan baru',
        'accepted' => 'Pesanan diterima',
        'in_progress' => 'Sedang dikerjakan',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
        'cancelled' => 'Dibatalkan',
    ][$status] ?? 'Dalam proses';
}

function provider_service_status_label(string $status): string
{
    return [
        'draft' => 'Draf',
        'active' => 'Aktif',
        'paused' => 'Dijeda',
    ][$status] ?? 'Tidak diketahui';
}

function provider_order_status_class(string $status): string
{
    return [
        'waiting_provider' => 'new',
        'accepted' => 'accepted',
        'in_progress' => 'progress',
        'completed' => 'completed',
        'rejected' => 'rejected',
        'cancelled' => 'cancelled',
    ][$status] ?? 'pending';
}

function provider_service_status_class(string $status): string
{
    return [
        'draft' => 'pending',
        'active' => 'completed',
        'paused' => 'pending',
    ][$status] ?? 'pending';
}

function provider_category_icon_markup(string $category): string
{
    $category = strtolower($category);
    if (str_contains($category, 'rumah') || str_contains($category, 'bangunan')) {
        $icon = '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>';
    } elseif (str_contains($category, 'bersih')) {
        $icon = '<path d="m12 3 2.2 6.8L21 12l-6.8 2.2L12 21l-2.2-6.8L3 12l6.8-2.2z"/>';
    } elseif (str_contains($category, 'teknologi')) {
        $icon = '<rect x="4" y="4" width="16" height="13" rx="2"/><path d="M8 21h8m-4-4v4"/>';
    } elseif (str_contains($category, 'kendaraan')) {
        $icon = '<path d="m5 11 2-5h10l2 5 2 2v5h-3v-2H6v2H3v-5z"/><path d="M5 11h14M7 14h.01M17 14h.01"/>';
    } elseif (str_contains($category, 'acara') || str_contains($category, 'hiburan')) {
        $icon = '<path d="M12 3v18m-9-9h18M5.6 5.6l12.8 12.8m0-12.8L5.6 18.4"/>';
    } elseif (str_contains($category, 'kecantikan') || str_contains($category, 'perawatan')) {
        $icon = '<circle cx="12" cy="12" r="8"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/>';
    } elseif (str_contains($category, 'kesehatan') || str_contains($category, 'kebugaran')) {
        $icon = '<path d="M3 12h4l3-7 4 14 3-7h4"/>';
    } elseif (str_contains($category, 'pendidikan') || str_contains($category, 'kursus')) {
        $icon = '<path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H12v18H5.5A2.5 2.5 0 0 0 3 23z"/><path d="M21 5.5A2.5 2.5 0 0 0 18.5 3H12v18h6.5a2.5 2.5 0 0 1 2.5 2z"/>';
    } elseif (str_contains($category, 'makanan') || str_contains($category, 'katering')) {
        $icon = '<path d="M4 11h16l-2 9H6z"/><path d="M7 7V4m5 3V3m5 4V4"/>';
    } elseif (str_contains($category, 'pindahan') || str_contains($category, 'logistik')) {
        $icon = '<path d="M3 7h11v11H3zM14 11h4l3 3v4h-7z"/><circle cx="7" cy="19" r="2"/><circle cx="18" cy="19" r="2"/>';
    } else {
        $icon = '<path d="M3 9h18v12H3zM8 9V5h8v4M3 14h18"/>';
    }

    return '<svg viewBox="0 0 24 24" aria-hidden="true">' . $icon . '</svg>';
}
