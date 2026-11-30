<?php
require_once __DIR__ . '/../../app/layout.php';

if (!empty($_SESSION['user'])) {
    $role = $_SESSION['user']['role'] ?? 'customer';
    $profileRoutes = [
        'customer' => '/public/customer/profil.php',
        'provider' => '/public/provider/profil.php',
        'admin' => '/public/admin/profil.php',
    ];
    header('Location: ' . ($profileRoutes[$role] ?? role_home($role)));
    exit;
}

page_start('Profil Saya', 'guest', 'Profil Saya', 'guest-profile-page');
section_heading(
    'AKUN JASA KITA',
    'Profil Saya',
    'Masuk atau buat akun untuk mengelola profil dan pesanan Anda.'
);
?>
<div class="guest-profile-content">
    <section class="guest-profile-card" aria-labelledby="guest-profile-title">
        <span class="guest-profile-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="8" r="4" />
                <path d="M5 21a7 7 0 0 1 14 0" />
            </svg>
        </span>
        <h2 id="guest-profile-title">Anda sedang menjelajah sebagai pengunjung</h2>
        <p>Masuk untuk melihat profil, mengelola informasi akun, dan melanjutkan pesanan jasa.</p>
        <div class="guest-profile-actions">
            <a class="btn btn-primary" href="/public/auth/login.php?role=customer">Masuk sebagai pelanggan</a>
            <a class="btn btn-outline" href="/public/auth/register.php">Buat akun</a>
        </div>
    </section>

    <section class="guest-profile-benefits" aria-labelledby="guest-benefits-title">
        <h2 id="guest-benefits-title">Dengan akun Jasa Kita, Anda dapat</h2>
        <ul>
            <li>Memesan dan memantau layanan jasa.</li>
            <li>Menghubungi penyedia jasa melalui fitur pesan.</li>
            <li>Menyimpan informasi profil dan lokasi Anda.</li>
        </ul>
    </section>
</div>
<?php
page_end();
?>
