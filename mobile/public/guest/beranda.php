<?php
require_once __DIR__.'/../../app/layout.php';

if (!function_exists('home_icon')) {
    function home_icon(string $name, string $class = ''): string
    {
        $paths = [
            'user' => '<circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/>',
            'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
            'arrow-right' => '<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>',
            'home' => '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
            'sparkles' => '<path d="M12 3l1.8 4.9 4.9 1.8-4.9 1.8L12 16.4l-1.8-4.9-4.9-1.8 4.9-1.8z"/><path d="M18 14l.9 2.4 2.4.9-2.4.9-.9 2.4-.9-2.4-2.4-.9 2.4-.9z"/>',
            'laptop' => '<rect x="4" y="5" width="16" height="11" rx="2"/><path d="M2 20h20"/>',
            'car' => '<path d="M5 16h14M6 16l1.2-5.2A2 2 0 0 1 9.1 9h5.8a2 2 0 0 1 1.9 1.8L18 16"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/>',
            'compass' => '<circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5z"/>',
            'check' => '<path d="m5 12 4 4 10-10"/>',
            'shield' => '<path d="M12 3l7 3v5c0 4.5-3 8-7 10-4-2-7-5.5-7-10V6z"/><path d="m9 12 2 2 4-4"/>',
            'card' => '<rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18"/>',
            'chat' => '<path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8z"/>',
        ];
        $path = $paths[$name] ?? $paths['compass'];
        $classAttr = $class !== '' ? ' class="' . e($class) . '"' : '';
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"' . $classAttr . ' aria-hidden="true">' . $path . '</svg>';
    }
}

page_start('Beranda', 'guest', 'Beranda', 'guest-home-page');

$providers = [];
$categoryIds = [];
$providerLoadError = '';
if ($pdo instanceof PDO) {
    $categoryQuery = $pdo->query('SELECT id, slug FROM categories');
    foreach ($categoryQuery->fetchAll() as $category) {
        $categoryIds[$category['slug']] = (int) $category['id'];
    }

    $providerQuery = $pdo->query(
        "SELECT provider.name, service.title AS service_title,
                category.name AS category_name, service.base_price,
                CASE WHEN provider.email LIKE '%@example.test' THEN 1 ELSE 0 END AS is_demo
         FROM users AS provider
         JOIN services AS service ON service.provider_id = provider.id
         LEFT JOIN categories AS category ON category.id = service.category_id
         WHERE provider.role = 'provider'
           AND provider.provider_status = 'approved'
           AND service.status = 'active'
           AND service.id = (
               SELECT MIN(active_service.id)
               FROM services AS active_service
               WHERE active_service.provider_id = provider.id
                 AND active_service.status = 'active'
           )
         ORDER BY provider.name
         LIMIT 3"
    );
    $providers = $providerQuery->fetchAll();
} else {
    $providerLoadError = 'Data penyedia jasa tidak dapat dimuat. Periksa koneksi database.';
}

$categories = [
    ['Rumah & Bangunan', 'home', 'rumah-bangunan'],
    ['Kebersihan', 'sparkles', 'kebersihan'],
    ['Teknologi', 'laptop', 'teknologi'],
    ['Kendaraan', 'car', 'kendaraan'],
];
?>
<div class="home-app">
    <section class="home-greeting" data-reveal>
        <div>
            <span class="home-eyebrow">JASA KITA · PENGUNJUNG</span>
            <h1>Halo, Pengunjung!</h1>
            <p>Ada yang bisa kami bantu hari ini?</p>
        </div>
        <a class="home-icon-button" href="/public/auth/login.php" aria-label="Masuk ke akun">
            <?= home_icon('user') ?>
        </a>
    </section>

    <form class="home-search" method="get" action="/public/guest/kategori.php" role="search" data-reveal>
        <?= home_icon('search') ?>
        <input
            type="search"
            name="q"
            placeholder="Cari servis AC, kebersihan, ..."
            aria-label="Cari layanan jasa"
        >
        <button class="home-search-button" type="submit" aria-label="Cari layanan">
            <?= home_icon('arrow-right') ?>
        </button>
    </form>

    <section class="home-section" aria-labelledby="guest-home-categories-title" data-reveal>
        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">KATEGORI</span>
                <h2 id="guest-home-categories-title">Layanan populer</h2>
            </div>
            <a href="/public/guest/kategori.php">Lihat semua <?= home_icon('arrow-right') ?></a>
        </div>
        <div class="home-categories">
            <?php foreach ($categories as [$label, $icon, $slug]): ?>
                <?php
                $categoryUrl = '/public/guest/kategori.php';
                if (isset($categoryIds[$slug])) {
                    $categoryUrl .= '?category=' . $categoryIds[$slug];
                }
                ?>
                <a class="home-category" href="<?= e($categoryUrl) ?>">
                    <span class="home-category-icon" aria-hidden="true"><?= home_icon($icon) ?></span>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-promo" data-reveal>
        <div class="home-promo-copy">
            <span>JASA BERKUALITAS</span>
            <h2>Tenaga ahli,<br>harga transparan.</h2>
            <p>Bandingkan penyedia, cek layanan, lalu pesan dengan tenang.</p>
            <a class="home-promo-cta" href="/public/guest/kategori.php">
                Jelajahi layanan <?= home_icon('arrow-right') ?>
            </a>
        </div>
        <img class="home-promo-image" src="/assets/img/hero-transparent.png" alt="" width="280" height="187">
    </section>

    <section class="home-section" aria-labelledby="guest-home-providers-title" data-reveal>
        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">TERVERIFIKASI</span>
                <h2 id="guest-home-providers-title">Penyedia terbaik</h2>
            </div>
            <a href="/public/guest/kategori.php">Lihat semua <?= home_icon('arrow-right') ?></a>
        </div>

        <?php if ($providerLoadError !== ''): ?>
            <div class="notice" role="alert"><?= e($providerLoadError) ?></div>
        <?php elseif ($providers === []): ?>
            <div class="home-empty">
                <span class="home-empty-icon" aria-hidden="true"><?= home_icon('compass') ?></span>
                <div>
                    <strong>Rekomendasi segera hadir</strong>
                    <p>Penyedia jasa akan tampil di sini setelah tersedia.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="home-provider-list">
                <?php foreach ($providers as $provider): ?>
                    <article class="home-provider-card">
                        <span class="home-provider-avatar" aria-hidden="true"><?= e(strtoupper(substr($provider['name'], 0, 1))) ?></span>
                        <div class="home-provider-info">
                            <div class="home-provider-heading">
                                <h3><?= e($provider['name']) ?></h3>
                                <?php if ($provider['is_demo']): ?>
                                    <span class="home-provider-demo">Demo</span>
                                <?php else: ?>
                                    <span class="home-provider-verified"><?= home_icon('check') ?> Terverifikasi</span>
                                <?php endif; ?>
                            </div>
                            <span class="home-provider-category"><?= e($provider['category_name'] ?? 'Layanan jasa') ?></span>
                            <p class="home-provider-service"><?= e($provider['service_title']) ?></p>
                            <div class="home-provider-footer">
                                <span class="home-provider-price">Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?> <small>/ mulai</small></span>
                                <a
                                    class="home-provider-cta"
                                    href="/public/guest/kategori.php?q=<?= e(rawurlencode($provider['name'])) ?>"
                                >Lihat</a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="home-trust" aria-label="Keunggulan Jasa Kita" data-reveal>
        <div class="home-trust-item">
            <span class="home-trust-icon" aria-hidden="true"><?= home_icon('shield') ?></span>
            <span>Penyedia terverifikasi</span>
        </div>
        <div class="home-trust-item">
            <span class="home-trust-icon" aria-hidden="true"><?= home_icon('card') ?></span>
            <span>Harga transparan</span>
        </div>
        <div class="home-trust-item">
            <span class="home-trust-icon" aria-hidden="true"><?= home_icon('chat') ?></span>
            <span>Chat langsung</span>
        </div>
    </section>
</div>
<?php
page_end();
?>
