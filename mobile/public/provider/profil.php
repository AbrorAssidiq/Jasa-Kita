<?php
require_once __DIR__ . '/../../app/layout.php';
require_role('provider');

$providerId = (int) (current_user()['id'] ?? 0);
$profile = [
    'name' => current_user()['name'] ?? 'Provider',
    'location' => '',
    'latitude' => null,
    'longitude' => null,
];
$submittedValues = [];
$error = '';
$databaseError = '';
$csrfSessionKey = 'provider_location_csrf';

if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
    $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION[$csrfSessionKey];

if ($pdo instanceof PDO) {
    $profileQuery = $pdo->prepare(
        'SELECT name, email, location, latitude, longitude
         FROM users
         WHERE id = ? AND role = \'provider\'
         LIMIT 1'
    );
    $profileQuery->execute([$providerId]);
    $databaseProfile = $profileQuery->fetch();
    if ($databaseProfile) {
        $profile = $databaseProfile;
    } else {
        $databaseError = 'Informasi provider tidak ditemukan. Silakan masuk kembali.';
    }
} else {
    $databaseError = 'Lokasi usaha tidak dapat dimuat. Periksa koneksi database.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $databaseError === '') {
    $postedToken = $_POST['csrf_token'] ?? '';
    $location = $_POST['location'] ?? '';
    $rawLatitude = $_POST['latitude'] ?? '';
    $rawLongitude = $_POST['longitude'] ?? '';

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } elseif (
        !is_string($location)
        || !is_string($rawLatitude)
        || !is_string($rawLongitude)
    ) {
        $error = 'Periksa kembali lokasi usaha yang dimasukkan.';
    } else {
        $location = trim($location);
        $rawLatitude = trim($rawLatitude);
        $rawLongitude = trim($rawLongitude);
        $submittedValues = [
            'location' => $location,
            'latitude' => $rawLatitude,
            'longitude' => $rawLongitude,
        ];
        $latitude = $rawLatitude === '' ? null : filter_var($rawLatitude, FILTER_VALIDATE_FLOAT);
        $longitude = $rawLongitude === '' ? null : filter_var($rawLongitude, FILTER_VALIDATE_FLOAT);
        $coordinatesValid = ($latitude === null && $longitude === null)
            || (
                $latitude !== false
                && $longitude !== false
                && $latitude !== null
                && $longitude !== null
                && $latitude >= -90
                && $latitude <= 90
                && $longitude >= -180
                && $longitude <= 180
            );
        $locationValid = preg_match('/^.{0,120}$/us', $location) === 1;

        if (!$locationValid || !$coordinatesValid) {
            $error = 'Lokasi maksimal 120 karakter. Pastikan koordinat GPS valid dan ambil kedua koordinat sekaligus.';
        } else {
            $update = $pdo->prepare(
                'UPDATE users
                 SET location = ?, latitude = ?, longitude = ?
                 WHERE id = ? AND role = \'provider\''
            );
            $update->execute([
                $location === '' ? null : $location,
                $latitude,
                $longitude,
                $providerId,
            ]);
            $_SESSION['provider_location_success'] = 'Lokasi usaha berhasil diperbarui.';
            header('Location: /public/provider/profil.php');
            exit;
        }
    }
}

$success = $_SESSION['provider_location_success'] ?? '';
unset($_SESSION['provider_location_success']);
$formValues = array_merge($profile, $submittedValues);

page_start('Lokasi usaha', 'provider', 'Lokasi usaha', 'provider-location-page');
section_heading(
    'PROVIDER · JASA KITA',
    'Atur lokasi usaha',
    'Titik GPS membantu pelanggan menemukan provider terdekat.'
);
?>
<?php if ($databaseError !== ''): ?>
    <div class="notice" role="alert"><?= e($databaseError) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="notice" role="alert"><?= e($error) ?></div>
<?php endif; ?>
<?php if ($success !== ''): ?>
    <div class="notice" role="status"><?= e($success) ?></div>
<?php endif; ?>

<section class="provider-location-panel">
    <?php if ($databaseError === ''): ?>
        <form class="provider-location-form" method="post">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input
                type="hidden"
                name="latitude"
                id="provider-latitude"
                value="<?= e($formValues['latitude'] ?? '') ?>"
            >
            <input
                type="hidden"
                name="longitude"
                id="provider-longitude"
                value="<?= e($formValues['longitude'] ?? '') ?>"
            >
            <div class="field">
                <label for="provider-location-name">Kota atau area layanan</label>
                <input
                    id="provider-location-name"
                    name="location"
                    maxlength="120"
                    value="<?= e($formValues['location'] ?? '') ?>"
                    data-saved-location="<?= e($profile['location'] ?? '') ?>"
                    placeholder="Contoh: Bandung"
                >
            </div>
            <button class="btn btn-outline" id="provider-use-location" type="button">
                Ambil titik GPS saat ini
            </button>
            <p class="provider-location-status" id="provider-location-status" role="status" aria-live="polite">
                <?php if ($formValues['latitude'] !== null && $formValues['latitude'] !== ''): ?>
                    Koordinat GPS sudah tersimpan. Perbarui bila lokasi usaha berubah.
                <?php else: ?>
                    Belum ada titik GPS. Izinkan akses lokasi pada perangkat ini.
                <?php endif; ?>
            </p>
            <?php if (str_ends_with((string) ($profile['email'] ?? ''), '@example.test')): ?>
                <p class="provider-location-note">
                    Akun demo menggunakan titik tengah kota. Ambil GPS usaha yang sebenarnya untuk jarak yang lebih akurat.
                </p>
            <?php endif; ?>
            <button class="btn btn-primary" type="submit">Simpan lokasi usaha</button>
        </form>
    <?php endif; ?>
</section>
<?php
page_end();
?>