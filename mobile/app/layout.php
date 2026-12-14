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
    $isAdminLoginPage = $role === 'admin' && $pageClass === 'login-page';
    $isAdminAuthPage = $role === 'admin'
        && in_array($pageClass, ['login-page', 'admin-auth-page'], true);
    $showMobileNav = in_array($role, ['guest', 'customer', 'provider'], true)
        && !str_starts_with($scriptName, '/public/auth/');
    $bodyClasses = array_filter([
        $role === 'admin' ? 'admin-panel' : 'mobile-only',
        $pageClass,
        $isAdminLoginPage ? 'admin-login-page' : '',
        $showMobileNav ? 'has-mobile-bottom-nav' : '',
    ]);
    $adminMenuItems = [
        ['Dashboard', '/public/admin/dashboard.php', 'dashboard'],
        ['Data Pesanan', '/public/admin/pesanan.php', 'orders'],
        ['Data Pelanggan', '/public/admin/pengguna.php?role=customer', 'customers'],
        ['Data Provider', '/public/admin/pengguna.php?role=provider', 'providers'],
        ['Layanan Jasa', '/public/admin/layanan.php', 'services'],
        ['Transaksi', '/public/admin/pembayaran.php', 'transactions'],
        ['Pembatalan', '/public/admin/pesanan.php?status=cancelled', 'cancellations'],
        ['Pengaduan', '/public/admin/pesan-masuk.php', 'complaints'],
        ['Rating & Ulasan', '/public/admin/ulasan.php', 'reviews'],
        ['Laporan', '/public/admin/laporan.php', 'reports'],
        ['Pengaturan', '/public/admin/pengaturan.php', 'settings'],
    ];
    $adminIcons = [
        'dashboard' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'orders' => '<path d="M7 3h10a2 2 0 0 1 2 2v16l-7-4-7 4V5a2 2 0 0 1 2-2z"/><path d="M9 8h6M9 11h6"/>',
        'customers' => '<circle cx="9" cy="8" r="3"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0M16 5.5a3 3 0 0 1 0 5.8M18 15a4.5 4.5 0 0 1 2.5 4"/>',
        'providers' => '<rect x="3" y="7" width="18" height="14" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18M10 12v2h4v-2"/>',
        'services' => '<path d="M4 5h16M4 12h16M4 19h16"/><circle cx="8" cy="5" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="10" cy="19" r="1"/>',
        'transactions' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/>',
        'cancellations' => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6m0-6-6 6"/>',
        'complaints' => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/><path d="M12 8v4m0 4h.01"/>',
        'reviews' => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>',
        'reports' => '<path d="M4 19V9m5 10V5m5 14v-7m5 7V3M2 21h20"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1a1.7 1.7 0 1 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 1 1-3.4 0v-.2A1.7 1.7 0 0 0 8 17.4l-.1.1a1.7 1.7 0 1 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9h-.2a1.7 1.7 0 1 1 0-3.4h.2A1.7 1.7 0 0 0 5.6 6l-.1-.1a1.7 1.7 0 1 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2v-.2a1.7 1.7 0 1 1 3.4 0v.2A1.7 1.7 0 0 0 17.2 4l.1-.1a1.7 1.7 0 1 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 1 1 0 3.4h-.2a1.7 1.7 0 0 0-1.4 2.3z"/>',
    ];
    $adminPageKey = '';
    if ($role === 'admin') {
        $scriptFile = basename($scriptName);
        $adminPageKey = match ($scriptFile) {
            'dashboard.php' => 'dashboard',
            'pesanan.php' => ($_GET['status'] ?? '') === 'cancelled' ? 'cancellations' : 'orders',
            'detail-pesanan.php' => 'orders',
            'pengguna.php', 'detail-pengguna.php' => ($_GET['role'] ?? '') === 'provider' ? 'providers' : 'customers',
            'verifikasi.php', 'detail-verifikasi.php' => 'providers',
            'layanan.php', 'detail-layanan.php', 'kategori.php' => 'services',
            'pembayaran.php', 'pendapatan.php', 'detail-pembayaran.php', 'refund.php',
            'detail-refund.php' => 'transactions',
            'pesan-masuk.php', 'detail-pesan.php', 'bantuan.php' => 'complaints',
            'ulasan.php' => 'reviews',
            'laporan.php', 'laporan-pesanan.php', 'laporan-keuangan.php' => 'reports',
            default => 'settings',
        };
    }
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
            ['Profil usaha', '/public/provider/profil.php'],
            ['Pendapatan', '/public/provider/pendapatan.php'],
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
    <link
        rel="stylesheet"
        href="/assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>"
    >
    <?php if ($role === 'admin'): ?>
        <link
            rel="stylesheet"
            href="/assets/css/admin.css?v=<?= filemtime(__DIR__ . '/../assets/css/admin.css') ?>"
        >
    <?php endif; ?>
    <?php if ($role === 'provider'): ?>
        <link
            rel="stylesheet"
            href="/assets/css/provider.css?v=<?= filemtime(__DIR__ . '/../assets/css/provider.css') ?>"
        >
    <?php endif; ?>
    <?php if ($pageClass === 'guest-home-page'): ?>
        <link
            rel="stylesheet"
            href="/assets/css/home.css?v=<?= filemtime(__DIR__ . '/../assets/css/home.css') ?>"
        >
    <?php endif; ?>
    <?php if (in_array($pageClass, ['login-page', 'admin-auth-page'], true)): ?>
        <link
            rel="stylesheet"
            href="/assets/css/login.css?v=<?= filemtime(__DIR__ . '/../assets/css/login.css') ?>"
        >
    <?php endif; ?>
</head>
<body<?= $bodyClasses ? ' class="' . e(implode(' ', $bodyClasses)) . '"' : '' ?> data-role="<?= e($role) ?>">
    <a class="skip-link" href="#main-content">Lewati ke konten</a>
    <?php if ($role === 'admin' && !$isAdminAuthPage): ?>
        <header class="admin-topbar">
            <a class="admin-brand" href="/public/admin/dashboard.php">
                <img src="/assets/img/logo.png" alt="" width="40" height="40">
                <span>Jasa Kita<small>ADMINISTRATOR</small></span>
            </a>
            <div class="admin-header-actions">
                <span class="admin-role-pill">Admin</span>
                <span class="admin-user-name"><?= e($user['name'] ?? 'Administrator') ?></span>
                <a class="admin-logout" href="/public/auth/logout.php">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                    <span>Keluar</span>
                </a>
            </div>
            <button
                class="admin-menu-toggle"
                type="button"
                aria-label="Buka navigasi Admin"
                aria-controls="admin-sidebar"
                aria-expanded="false"
                data-admin-menu-toggle
            ><span></span><span></span><span></span></button>
        </header>
        <aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi Admin">
            <span class="admin-sidebar-heading">Menu utama</span>
            <nav class="admin-sidebar-nav">
                <?php foreach ($adminMenuItems as [$label, $href, $key]): ?>
                    <?php $isActive = $adminPageKey === $key; ?>
                    <a
                        href="<?= e($href) ?>"
                        class="<?= $isActive ? 'active' : '' ?>"
                        <?= $isActive ? 'aria-current="page"' : '' ?>
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true"><?= $adminIcons[$key] ?></svg>
                        <span><?= e($label) ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="admin-sidebar-footer">
                <span class="admin-sidebar-footer-mark">JK</span>
                <span>Jasa Kita<small>Admin Panel</small></span>
            </div>
        </aside>
        <button class="admin-sidebar-backdrop" type="button" aria-label="Tutup navigasi Admin" data-admin-menu-close></button>
        <div class="admin-main">
    <?php elseif (!$isAdminAuthPage): ?>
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
            <?php if ($role === 'provider'): ?>
                <a class="provider-mobile-logout" href="/public/auth/logout.php">Keluar dari akun</a>
            <?php endif; ?>
        </nav>
        <div class="top-actions">
            <?php if ($user): ?>
                <span class="user-chip"><?= e($user['name'] ?? 'Pengguna') ?></span>
                <?php if ($role !== 'customer' || $pageClass !== 'customer-home-page'): ?>
                    <a class="btn btn-outline btn-sm" href="/public/auth/logout.php">Keluar</a>
                <?php endif; ?>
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
    <?php endif; ?>
    <main class="page-shell" id="main-content">
<?php
}

function page_end(): void
{
    $scriptFile = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $isAdminShell = (current_user()['role'] ?? '') === 'admin'
        && !in_array($scriptFile, ['login.php', 'forgot-password.php', 'reset-password.php'], true);
?>
    </main>
    <footer class="footer">
        <span>© <?= date('Y') ?> Jasa Kita</span>
        <span>Temukan jasa. Percayakan pekerjaan. Selesaikan bersama.</span>
    </footer>
    <?php mobile_bottom_nav(); ?>
    <?php if ($isAdminShell): ?>
        </div>
    <?php endif; ?>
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
    } elseif (str_starts_with($scriptName, '/public/provider/')) {
        $items = [
            ['Beranda', '/public/provider/dashboard.php', 'home'],
            ['Pesanan', '/public/provider/pesanan.php', 'orders'],
            ['Layanan', '/public/provider/layanan.php', 'services'],
            ['Pendapatan', '/public/provider/pendapatan.php', 'income'],
            ['Profil', '/public/provider/pengaturan.php', 'profile'],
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
        'services' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4V2m8 2V2M3 9h18M8 13h3m-3 3h7"/>',
        'income' => '<path d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
    ];
    $currentPath = $scriptName;
    $providerGroups = [
        'home' => ['/public/provider/dashboard.php'],
        'orders' => [
            '/public/provider/pesanan.php',
            '/public/provider/detail-pesanan.php',
            '/public/provider/konfirmasi-pesanan.php',
            '/public/provider/chat.php',
            '/public/provider/progres-pekerjaan.php',
            '/public/provider/mulai-pekerjaan.php',
        ],
        'services' => [
            '/public/provider/layanan.php',
            '/public/provider/tambah-layanan.php',
            '/public/provider/edit-layanan.php',
        ],
        'income' => [
            '/public/provider/pendapatan.php',
            '/public/provider/riwayat-transaksi.php',
        ],
        'profile' => [
            '/public/provider/pengaturan.php',
            '/public/provider/profil.php',
            '/public/provider/verifikasi.php',
            '/public/provider/status-verifikasi.php',
            '/public/provider/jadwal.php',
            '/public/provider/notifikasi.php',
            '/public/provider/ulasan.php',
            '/public/provider/ajukan-material.php',
            '/public/provider/riwayat-material.php',
        ],
    ];
?>
    <nav class="mobile-bottom-nav" aria-label="Navigasi utama">
        <?php foreach ($items as [$label, $href, $icon]): ?>
            <?php
            $hrefPath = parse_url($href, PHP_URL_PATH);
            $isProviderActive = str_starts_with($scriptName, '/public/provider/')
                && in_array($currentPath, $providerGroups[$icon] ?? [], true);
            $isActive = $isProviderActive || $currentPath === $hrefPath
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
