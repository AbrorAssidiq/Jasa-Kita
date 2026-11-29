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
];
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

if ($pdo instanceof PDO) {
    $profileQuery = $pdo->prepare(
        'SELECT name, email, phone, location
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
} else {
    $databaseError = 'Informasi profil tidak dapat dimuat. Periksa koneksi database.';
}

$formValues = array_merge($profile, $submittedValues);

page_start('Edit Profil', 'customer', 'Edit Profil', 'customer-profile-edit-page');
section_heading(
    'PENGATURAN AKUN',
    'Edit Profil',
    'Perbarui nama, nomor telepon, dan lokasi Anda.'
);
?>
<?php if ($databaseError !== ''): ?>
    <div class="notice" role="alert"><?= e($databaseError) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="notice" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<section class="profile-card profile-edit" id="profile-edit" aria-label="Formulir edit profil">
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
                <a class="btn btn-outline" href="/public/customer/profil.php">Kembali ke profil</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php
page_end();
?>
