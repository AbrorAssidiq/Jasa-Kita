<?php
require_once __DIR__ . '/bootstrap.php';

function page_start(
    string $title,
    string $role = 'guest',
    string $active = '',
    string $pageClass = ''
): void {
    $user = current_user();
    $menus = [
        'guest' => [
            ['Beranda', '/public/guest/beranda.php'],
            ['Kategori', '/public/guest/kategori.php'],
            ['Cara Kerja', '/public/guest/cara-kerja.php'],
        ],
        'customer' => [
            ['Dashboard', '/public/customer/dashboard.php'],
            ['Pesanan', '/public/customer/pesanan.php'],
            ['Chat', '/public/customer/chat.php'],
            ['Profil', '/public/customer/profil.php'],
        ],
        'provider' => [
            ['Dashboard', '/public/provider/dashboard.php'],
            ['Pesanan', '/public/provider/pesanan.php'],
            ['Layanan', '/public/provider/layanan.php'],
            ['Pendapatan', '/public/provider/pendapatan.php'],
        ],
        'admin' => [
            ['Dashboard', '/public/admin/dashboard.php'],
            ['Pengguna', '/public/admin/pengguna.php'],
            ['Verifikasi', '/public/admin/verifikasi.php'],
            ['Pesanan', '/public/admin/pesanan.php'],
        ],
    ];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Jasa Kita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if ($pageClass === 'login-page'): ?>
        <link rel="stylesheet" href="/assets/css/login.css">
    <?php endif; ?>
</head>
<body<?= $pageClass !== '' ? ' class="' . e($pageClass) . '"' : '' ?> data-role="<?= e($role) ?>">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <header class="topbar">
        <a
            class="brand"
            href="/public/guest/beranda.php"
            aria-label="Jasa Kita - beranda"
        >
            <img class="brand-logo" src="/assets/img/logo.png" alt="" width="44" height="44">
            <span>jasa<span class="brand-blue">kita</span><small>layanan jadi lebih mudah</small></span>
        </a>
        <nav class="main-nav" id="primary-navigation">
            <?php foreach ($menus[$role] as [$label, $href]): ?>
                <a
                    class="<?= $active === $label ? 'active' : '' ?>"
                    href="<?= e($href) ?>"
                ><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="top-actions">
            <?php if ($user): ?>
                <span class="user-chip"><?= e($user['name'] ?? 'Pengguna') ?></span>
                <a class="btn btn-outline btn-sm" href="/public/auth/logout.php">Keluar</a>
            <?php else: ?>
                <a class="text-link" href="/public/auth/login.php">Masuk</a>
                <a class="btn btn-primary btn-sm" href="/public/auth/register.php">Daftar</a>
            <?php endif; ?>
        </div>
        <button
            class="mobile-menu"
            type="button"
            aria-label="Buka navigasi"
            aria-controls="primary-navigation"
            aria-expanded="false"
        >☰</button>
    </header>
    <main class="page-shell" id="main-content">
<?php
}

function page_end(): void
{
?>
    </main>
    <footer class="footer">
        <span>© <?= date('Y') ?> Jasa Kita</span>
        <span>Temukan jasa. Percayakan pekerjaan. Selesaikan bersama.</span>
    </footer>
    <script src="/assets/js/app.js"></script>
</body>
</html>
<?php
}

function section_heading(string $eyebrow, string $title, string $desc = ''): void
{
?>
    <div class="section-heading" data-reveal>
        <span class="eyebrow"><?= e($eyebrow) ?></span>
        <h1><?= e($title) ?></h1>
        <?php if ($desc): ?>
            <p><?= e($desc) ?></p>
        <?php endif; ?>
    </div>
<?php
}
