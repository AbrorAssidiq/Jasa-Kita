<?php
require_once __DIR__ . '/bootstrap.php';

function page_start(
    string $title,
    string $role = 'guest',
    string $active = '',
    string $pageClass = ''
): void {
    $user = current_user();
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $showMobileNav = in_array($role, ['guest', 'customer'], true)
        && !str_starts_with($scriptName, '/public/auth/');
    $bodyClasses = array_filter([
        'mobile-only',
        $pageClass,
        $showMobileNav ? 'has-mobile-bottom-nav' : '',
    ]);
    $menus = [
        'guest' => [
            ['Beranda', '/public/guest/beranda.php'],
            ['Kategori', '/public/guest/kategori.php'],
            ['Profil Saya', '/public/guest/profil.php'],
        ],
        'customer' => [
            ['Dashboard', '/public/customer/dashboard.php'],
            ['Pesanan', '/public/customer/pesanan.php'],
            ['Chat', '/public/customer/chat.php'],
            ['Profil', '/public/customer/profil.php'],
            ['Edit Profil', '/public/customer/edit-profil.php'],
        ],
        'provider' => [
            ['Dashboard', '/public/provider/dashboard.php'],
            ['Pesanan', '/public/provider/pesanan.php'],
            ['Layanan', '/public/provider/layanan.php'],
            ['Lokasi usaha', '/public/provider/profil.php'],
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
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link rel="stylesheet" href="/assets/css/style.css">
    <?php if ($pageClass === 'guest-home-page'): ?>
        <link
            rel="stylesheet"
            href="/assets/css/home.css?v=<?= filemtime(__DIR__ . '/../assets/css/home.css') ?>"
        >
    <?php endif; ?>
    <?php if ($pageClass === 'login-page'): ?>
        <link rel="stylesheet" href="/assets/css/login.css">
    <?php endif; ?>
</head>
<body<?= $bodyClasses ? ' class="' . e(implode(' ', $bodyClasses)) . '"' : '' ?> data-role="<?= e($role) ?>">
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
    <?php mobile_bottom_nav(); ?>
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

function mobile_bottom_nav(): void
{
    $scriptName = parse_url($_SERVER['SCRIPT_NAME'] ?? '', PHP_URL_PATH) ?: '';

    if (str_starts_with($scriptName, '/public/customer/')) {
        $items = [
            ['Beranda', '/public/customer/dashboard.php', 'home'],
            ['Kategori', '/public/customer/jelajahi-layanan.php', 'categories'],
            ['Pesanan', '/public/customer/pesanan.php', 'orders'],
            ['Chat', '/public/customer/chat.php', 'chat'],
            ['Profil', '/public/customer/profil.php', 'profile'],
        ];
    } elseif (str_starts_with($scriptName, '/public/guest/')) {
        $items = [
            ['Beranda', '/public/guest/beranda.php', 'home'],
            ['Kategori', '/public/guest/kategori.php', 'categories'],
            ['Profil Saya', '/public/guest/profil.php', 'profile'],
        ];
    } else {
        return;
    }

    $icons = [
        'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'categories' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'orders' => '<path d="M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z"/><path d="M9 8h6M9 11h6"/>',
        'chat' => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>',
        'profile' => '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>',
    ];
    $currentPath = $scriptName;
?>
    <nav class="mobile-bottom-nav" aria-label="Navigasi utama">
        <?php foreach ($items as [$label, $href, $icon]): ?>
            <?php
            $hrefPath = parse_url($href, PHP_URL_PATH);
            $isActive = $currentPath === $hrefPath
                || (
                    $currentPath === '/public/customer/edit-profil.php'
                    && $hrefPath === '/public/customer/profil.php'
                );
            ?>
            <a
                href="<?= e($href) ?>"
                class="<?= $isActive ? 'active' : '' ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >
                <svg viewBox="0 0 24 24" aria-hidden="true"><?= $icons[$icon] ?></svg>
                <span><?= e($label) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
<?php
}
