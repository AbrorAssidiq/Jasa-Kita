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
$error = '';
$submittedValues = [];
$csrfSessionKey = 'customer_profile_csrf';

if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
    $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION[$csrfSessionKey];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } elseif (!is_string($name) || !is_string($phone) || !is_string($location)) {
        $error = 'Periksa kembali data profil yang dimasukkan.';
    } else {
        $name = trim($name);
        $phone = trim($phone);
        $location = trim($location);
        $submittedValues = [
            'name' => $name,
            'phone' => $phone,
            'location' => $location,
        ];
        $validName = preg_match('/^.{1,120}$/us', $name) === 1;
        $validPhone = strlen($phone) <= 30;
        $validLocation = preg_match('/^.{0,120}$/us', $location) === 1;

        if (!$validName || !$validPhone || !$validLocation) {
            $error = 'Pastikan nama diisi dan batas panjang tidak terlampaui: nama 120 karakter, telepon 30 karakter, dan lokasi 120 karakter.';
        } elseif (!($pdo instanceof PDO)) {
            $error = 'Profil belum dapat disimpan karena koneksi database tidak tersedia.';
        } else {
            $update = $pdo->prepare(
                'UPDATE users SET name = ?, phone = ?, location = ? WHERE id = ? AND role = \'customer\''
            );
            $update->execute([
                $name,
                $phone === '' ? null : $phone,
                $location === '' ? null : $location,
                $customerId,
            ]);
            $_SESSION['user']['name'] = $name;
            $_SESSION['profile_success'] = 'Profil berhasil diperbarui.';
            header('Location: /public/customer/profil.php');
            exit;
        }
    }
}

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

$formValues = array_merge($profile, $submittedValues);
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
    <?php if ($error !== ''): ?>
        <div class="notice" role="alert"><?= e($error) ?></div>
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
        <a class="btn profile-edit-link" href="#profile-edit">Edit profil <span aria-hidden="true">↓</span></a>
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
                <a class="profile-menu-item" href="/public/customer/pesanan.php">
                    <span class="profile-menu-icon" aria-hidden="true">▤</span>
                    <span><strong>Pesanan saya</strong><small>Lihat status dan riwayat pesanan</small></span>
                    <span class="profile-menu-arrow" aria-hidden="true">›</span>
                </a>
                <a class="profile-menu-item" href="/public/customer/chat.php">
                    <span class="profile-menu-icon" aria-hidden="true">◌</span>
                    <span><strong>Pesan</strong><small>Lanjutkan percakapan dengan provider</small></span>
                    <span class="profile-menu-arrow" aria-hidden="true">›</span>
                </a>
                <a class="profile-menu-item" href="/public/customer/jelajahi-layanan.php">
                    <span class="profile-menu-icon" aria-hidden="true">⌕</span>
                    <span><strong>Cari layanan</strong><small>Temukan layanan yang Anda butuhkan</small></span>
                    <span class="profile-menu-arrow" aria-hidden="true">›</span>
                </a>
                <a class="profile-menu-item profile-logout" href="/public/auth/logout.php">
                    <span class="profile-menu-icon" aria-hidden="true">↪</span>
                    <span><strong>Keluar</strong><small>Keluar dari akun ini</small></span>
                    <span class="profile-menu-arrow" aria-hidden="true">›</span>
                </a>
            </nav>
        </section>
    </div>

    <section class="profile-card profile-edit" id="profile-edit" aria-labelledby="profile-edit-title">
        <div class="profile-card-heading">
            <div>
                <span class="eyebrow">PENGATURAN AKUN</span>
                <h2 id="profile-edit-title">Edit profil</h2>
                <p>Perbarui nama, nomor telepon, atau lokasi Anda.</p>
            </div>
        </div>
        <?php if ($databaseError === ''): ?>
            <form method="post" class="profile-edit-form">
                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                <div class="field">
                    <label for="profile-name">Nama lengkap</label>
                    <input id="profile-name" name="name" maxlength="120" autocomplete="name" value="<?= e($formValues['name']) ?>" required>
                </div>
                <div class="field">
                    <label for="profile-email">Email</label>
                    <input id="profile-email" type="email" value="<?= e($profile['email']) ?>" readonly>
                    <small>Email digunakan untuk masuk dan belum dapat diubah di sini.</small>
                </div>
                <div class="field">
                    <label for="profile-phone">Nomor telepon</label>
                    <input id="profile-phone" type="tel" name="phone" maxlength="30" autocomplete="tel" value="<?= e($formValues['phone'] ?? '') ?>" placeholder="Contoh: 081234567890">
                </div>
                <div class="field">
                    <label for="profile-location">Lokasi</label>
                    <input id="profile-location" name="location" maxlength="120" autocomplete="address-level2" value="<?= e($formValues['location'] ?? '') ?>" placeholder="Contoh: Jakarta Selatan">
                </div>
                <div class="profile-edit-actions">
                    <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                </div>
            </form>
        <?php endif; ?>
    </section>
</div>
<?php
page_end();
?>
