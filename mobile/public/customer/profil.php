<?php
require_once __DIR__ . '/../../app/layout.php';
require_role('customer');

$user = current_user();
$customerId = (int) ($user['id'] ?? 0);
$profile = [
    'name' => $user['name'] ?? 'Pelanggan',
    'email' => '',
    'phone' => '',
    'location' => '',
    'created_at' => null,
];
$stats = ['total' => 0, 'active' => 0, 'completed' => 0];
$databaseError = '';
$success = $_SESSION['profile_success'] ?? '';
unset($_SESSION['profile_success']);

if ($pdo instanceof PDO) {
    $profileQuery = $pdo->prepare(
        'SELECT name, email, phone, location, created_at
         FROM users
         WHERE id = ? AND role = \'customer\'
         LIMIT 1'
    );
    $profileQuery->execute([$customerId]);
    $databaseProfile = $profileQuery->fetch();

    if ($databaseProfile) {
        $profile = $databaseProfile;
    } else {
        $databaseError = 'Informasi akun tidak ditemukan. Silakan masuk kembali.';
    }

    $statsQuery = $pdo->prepare(
        "SELECT COUNT(*) AS total,
                SUM(CASE WHEN status IN ('waiting_provider', 'accepted', 'in_progress') THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed
         FROM orders
         WHERE customer_id = ?"
    );
    $statsQuery->execute([$customerId]);
    $orderStats = $statsQuery->fetch();
    if ($orderStats) {
        $stats = array_map('intval', $orderStats);
    }
} else {
    $databaseError = 'Informasi profil tidak dapat dimuat. Periksa koneksi database.';
}

$initial = strtoupper(substr((string) $profile['name'], 0, 1));
$joinedAt = !empty($profile['created_at'])
    ? date('d M Y', strtotime($profile['created_at']))
    : '';

page_start('Profil pelanggan', 'customer', 'Profil', 'customer-profile-page');
section_heading('AKUN PELANGGAN', 'Profil saya', 'Kelola informasi akun dan lihat aktivitas Anda di Jasa Kita.');
?>
<div class="customer-profile">
    <?php if ($databaseError !== ''): ?>
        <div class="notice" role="alert"><?= e($databaseError) ?></div>
    <?php endif; ?>
    <?php if ($success !== ''): ?>
        <div class="profile-success" role="status"><?= e($success) ?></div>
    <?php endif; ?>
    <section class="profile-hero" aria-label="Ringkasan profil">
        <div class="profile-identity">
            <div class="profile-avatar" aria-hidden="true"><?= e($initial) ?></div>
            <div>
                <span class="profile-role">Akun pelanggan</span>
                <h2><?= e($profile['name']) ?></h2>
                <p><?= e($profile['email'] ?: 'Email belum tersedia') ?></p>
            </div>
        </div>
        <a class="btn profile-edit-link" href="/public/customer/edit-profil.php">Edit profil <span aria-hidden="true">→</span></a>
        <?php if ($joinedAt !== ''): ?>
            <span class="profile-member-since">Bergabung <?= e($joinedAt) ?></span>
        <?php endif; ?>
    </section>

    <section class="profile-stats" aria-label="Ringkasan pesanan">
        <div class="profile-stat">
            <span>Total pesanan</span>
            <strong><?= $stats['total'] ?></strong>
        </div>
        <div class="profile-stat">
            <span>Sedang berjalan</span>
            <strong><?= $stats['active'] ?></strong>
        </div>
        <div class="profile-stat">
            <span>Pesanan selesai</span>
            <strong><?= $stats['completed'] ?></strong>
        </div>
    </section>

    <div class="profile-sections">
        <section class="profile-card" aria-labelledby="profile-info-title">
            <div class="profile-card-heading">
                <div>
                    <span class="eyebrow">DATA AKUN</span>
                    <h2 id="profile-info-title">Informasi pribadi</h2>
                </div>
            </div>
            <dl class="profile-details">
                <div>
                    <dt>Nama lengkap</dt>
                    <dd><?= e($profile['name']) ?></dd>
                </div>
                <div>
                    <dt>Email</dt>
                    <dd><?= e($profile['email'] ?: 'Belum tersedia') ?></dd>
                </div>
                <div>
                    <dt>Nomor telepon</dt>
                    <dd><?= e($profile['phone'] ?: 'Belum ditambahkan') ?></dd>
                </div>
                <div>
                    <dt>Lokasi</dt>
                    <dd><?= e($profile['location'] ?: 'Belum ditambahkan') ?></dd>
                </div>
            </dl>
        </section>

        <section class="profile-card" aria-labelledby="profile-menu-title">
            <div class="profile-card-heading">
                <div>
                    <span class="eyebrow">AKTIVITAS</span>
                    <h2 id="profile-menu-title">Akses cepat</h2>
                </div>
            </div>
            <nav class="profile-menu" aria-label="Akses cepat profil">
                <a class="profile-menu-item profile-logout" href="/public/auth/logout.php">
                    <span class="profile-menu-icon" aria-hidden="true">↪</span>
                    <span><strong>Keluar</strong><small>Keluar dari akun ini</small></span>
                    <span class="profile-menu-arrow" aria-hidden="true">›</span>
                </a>
            </nav>
        </section>
    </div>

</div>
<?php
page_end();
?>
