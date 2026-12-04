<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/provider_pages.php';
require_role('provider');

$providerId = (int) (current_user()['id'] ?? 0);
$profile = [
    'name' => current_user()['name'] ?? 'Provider',
    'business_name' => '',
    'business_image_path' => null,
    'phone' => '',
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
        'SELECT name, email, business_name, business_image_path, phone, location, latitude, longitude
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
    $databaseError = 'Profil usaha tidak dapat dimuat. Periksa koneksi database.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $databaseError === '') {
    $postedToken = $_POST['csrf_token'] ?? '';
    $businessName = $_POST['business_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $location = $_POST['location'] ?? '';
    $rawLatitude = $_POST['latitude'] ?? '';
    $rawLongitude = $_POST['longitude'] ?? '';

    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $error = 'Permintaan tidak valid. Muat ulang halaman lalu coba kembali.';
    } elseif (
        !is_string($businessName)
        || !is_string($phone)
        || !is_string($location)
        || !is_string($rawLatitude)
        || !is_string($rawLongitude)
    ) {
        $error = 'Periksa kembali lokasi usaha yang dimasukkan.';
    } else {
        $businessName = trim($businessName);
        $phone = trim($phone);
        $location = trim($location);
        $rawLatitude = trim($rawLatitude);
        $rawLongitude = trim($rawLongitude);
        $submittedValues = [
            'business_name' => $businessName,
            'phone' => $phone,
            'location' => $location,
            'latitude' => $rawLatitude,
            'longitude' => $rawLongitude,
        ];
        $businessNameValid = preg_match('/^[\s\S]{0,150}$/u', $businessName) === 1;
        $phoneValid = preg_match('/^[0-9+().\-\s]{0,30}$/D', $phone) === 1;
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

        if (!$businessNameValid) {
            $error = 'Nama usaha maksimal 150 karakter.';
        } elseif (!$phoneValid) {
            $error = 'Nomor telepon hanya boleh berisi angka dan tanda + ( ) . -.';
        } elseif (!$locationValid || !$coordinatesValid) {
            $error = 'Lokasi maksimal 120 karakter. Pastikan koordinat GPS valid dan ambil kedua koordinat sekaligus.';
        } else {
            $upload = $_FILES['business_image'] ?? null;
            if (!is_array($upload)) {
                $error = 'Data foto tidak valid. Pilih ulang foto lalu coba kembali.';
            } else {
                $uploadResult = provider_store_business_image($upload, $providerId);
                if (is_string($uploadResult['error'] ?? null)) {
                    $error = $uploadResult['error'];
                } else {
                    $uploadedImagePath = is_string($uploadResult['path'] ?? null)
                        ? $uploadResult['path']
                        : null;
                    $oldImagePath = provider_business_image_url($profile['business_image_path'] ?? null);
                    $imagePath = $uploadedImagePath ?? $oldImagePath;

                    try {
                        $update = $pdo->prepare(
                            'UPDATE users
                             SET business_name = ?, business_image_path = ?, phone = ?, location = ?, latitude = ?, longitude = ?
                             WHERE id = ? AND role = \'provider\''
                        );
                        $update->execute([
                            $businessName === '' ? null : $businessName,
                            $imagePath,
                            $phone === '' ? null : $phone,
                            $location === '' ? null : $location,
                            $latitude,
                            $longitude,
                            $providerId,
                        ]);
                    } catch (PDOException $exception) {
                        if ($uploadedImagePath !== null) {
                            provider_delete_business_image($uploadedImagePath, $providerId);
                        }
                        error_log('Unable to update Provider profile: ' . $exception->getMessage());
                        $error = 'Profil usaha belum dapat disimpan. Periksa koneksi database lalu coba kembali.';
                    }

                    if ($error === '') {
                        if ($uploadedImagePath !== null && $oldImagePath !== null) {
                            provider_delete_business_image($oldImagePath, $providerId);
                        }
                        $_SESSION['provider_profile_success'] = 'Profil usaha berhasil diperbarui.';
                        header('Location: /public/provider/profil.php');
                        exit;
                    }
                }
            }
        }
    }
}

$success = $_SESSION['provider_profile_success'] ?? '';
unset($_SESSION['provider_profile_success']);
$formValues = array_merge($profile, $submittedValues);
$profileImageUrl = provider_business_image_url($profile['business_image_path'] ?? null);

page_start('Profil usaha', 'provider', 'Profil usaha', 'provider-location-page');
section_heading(
    'PROVIDER · JASA KITA',
    'Lengkapi profil usaha',
    'Tambahkan nama usaha, kontak, dan area layanan agar pelanggan lebih mudah mengenalimu.'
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
        <form class="provider-location-form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <div class="provider-business-image-field">
                <div class="provider-business-image-preview">
                    <?php if ($profileImageUrl !== null): ?>
                        <img src="<?= e($profileImageUrl) ?>" alt="Foto profil usaha">
                    <?php else: ?>
                        <span aria-hidden="true">JK</span>
                    <?php endif; ?>
                </div>
                <div class="provider-business-image-input">
                    <label for="provider-business-image">Foto profil atau cover usaha</label>
                    <input
                        id="provider-business-image"
                        name="business_image"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                    >
                    <small>JPG, PNG, atau WebP · maksimal 2 MB.</small>
                </div>
            </div>
            <div class="field">
                <label for="provider-business-name">Nama usaha</label>
                <input
                    id="provider-business-name"
                    name="business_name"
                    maxlength="150"
                    value="<?= e($formValues['business_name'] ?? '') ?>"
                    autocomplete="organization"
                    placeholder="Contoh: Bengkel Maju Jaya"
                >
            </div>
            <div class="field">
                <label for="provider-phone">Nomor telepon usaha</label>
                <input
                    id="provider-phone"
                    name="phone"
                    type="tel"
                    maxlength="30"
                    value="<?= e($formValues['phone'] ?? '') ?>"
                    autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                >
            </div>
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
            <button class="btn btn-primary" type="submit">Simpan profil usaha</button>
        </form>
    <?php endif; ?>
</section>
<?php
page_end();
?>