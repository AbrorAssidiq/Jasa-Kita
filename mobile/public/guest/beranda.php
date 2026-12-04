<?php
require_once __DIR__.'/../../app/layout.php';
require_once __DIR__.'/../../app/home_helpers.php';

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
$categories = [];
$providerLoadError = '';
if ($pdo instanceof PDO) {
    $categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name')->fetchAll();

    $providerQuery = $pdo->query(
        "SELECT COALESCE(NULLIF(provider.business_name, ''), provider.name) AS name,
                provider.location, service.title AS service_title,
                category.name AS category_name, category.slug AS category_slug,
                service.base_price,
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
         ORDER BY COALESCE(NULLIF(provider.business_name, ''), provider.name)
         LIMIT 3"
    );
    $providers = $providerQuery->fetchAll();
} else {
    $providerLoadError = 'Data penyedia jasa tidak dapat dimuat. Periksa koneksi database.';
}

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
            placeholder="Contoh: servis AC, katering, pindahan"
            aria-label="Cari layanan jasa"
        >
        <button class="home-search-button" type="submit" aria-label="Cari layanan">
            <?= home_icon('arrow-right') ?>
        </button>
    </form>

    <section class="home-promo" data-reveal>
        <div class="home-promo-copy">
            <span>PILIH SESUAI KEBUTUHAN</span>
            <h2>Cari jasa yang tepat, dengan harga jelas.</h2>
            <p>Bandingkan jenis layanan, area penyedia, dan harga awal sebelum memilih.</p>
            <a class="home-promo-cta" href="/public/guest/kategori.php">
                Lihat semua layanan <?= home_icon('arrow-right') ?>
            </a>
        </div>
        <img class="home-promo-image" src="/assets/img/hero-transparent.png" alt="" width="280" height="187">
    </section>

    <section class="home-section" aria-labelledby="guest-home-categories-title" data-reveal>
        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">KATEGORI</span>
                <h2 id="guest-home-categories-title">Jelajahi berdasarkan kebutuhan</h2>
            </div>
            <a href="/public/guest/kategori.php">Lihat semua <?= home_icon('arrow-right') ?></a>
        </div>
        <?php if ($categories === []): ?>
            <div class="notice" role="alert">Kategori layanan belum dapat dimuat. Periksa koneksi database.</div>
        <?php else: ?>
        <div class="home-categories">
            <?php foreach ($categories as $category): ?>
                <?php
                if ($category['slug'] === 'rumah-bangunan') {
                    $categoryUrl = '/public/guest/penyedia-rumah.php';
                } elseif ($category['slug'] === 'kebersihan') {
                    $categoryUrl = '/public/guest/penyedia-kebersihan.php';
                } elseif ($category['slug'] === 'teknologi') {
                    $categoryUrl = '/public/guest/penyedia-teknologi.php';
                } elseif ($category['slug'] === 'kendaraan') {
                    $categoryUrl = '/public/guest/penyedia-kendaraan.php';
                } else {
                    $categoryUrl = '/public/guest/kategori.php?category=' . (int) $category['id'];
                }
                ?>
                <a class="home-category" href="<?= e($categoryUrl) ?>">
                    <span class="home-category-icon"><?= homepage_category_icon($category['slug']) ?></span>
                    <span><?= e($category['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <section class="home-section" aria-labelledby="guest-home-providers-title" data-reveal>
        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">LAYANAN AKTIF</span>
                <h2 id="guest-home-providers-title">Layanan dari penyedia</h2>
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
                        <span class="home-provider-avatar"><?= homepage_category_icon($provider['category_slug'] ?? '') ?></span>
                        <div class="home-provider-info">
                            <div class="home-provider-heading">
                                <h3><?= e($provider['name']) ?></h3>
                                <?php if ($provider['is_demo']): ?>
                                    <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                                <?php else: ?>
                                    <span class="home-provider-verified"><?= home_icon('check') ?> Terverifikasi</span>
                                <?php endif; ?>
                            </div>
                            <span class="home-provider-category"><?= e($provider['category_name'] ?? 'Layanan jasa') ?></span>
                            <p class="home-provider-service"><?= e($provider['service_title']) ?></p>
                            <span class="home-provider-location"><?= home_icon('compass') ?> <?= e($provider['location'] ?: 'Lokasi belum dicantumkan') ?></span>
                            <div class="home-provider-footer">
                                <span class="home-provider-price">Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?> <small>/ mulai</small></span>
                                <a
                                    class="home-provider-cta"
                                    href="/public/guest/kategori.php?q=<?= e(rawurlencode($provider['service_title'])) ?>"
                                >Lihat layanan</a>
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
            <span>Akun penyedia disetujui</span>
        </div>
        <div class="home-trust-item">
            <span class="home-trust-icon" aria-hidden="true"><?= home_icon('card') ?></span>
            <span>Harga awal ditampilkan</span>
        </div>
        <div class="home-trust-item">
            <span class="home-trust-icon" aria-hidden="true"><?= home_icon('compass') ?></span>
            <span>Pilihan kategori jelas</span>
        </div>
    </section>
</div>
<?php
page_end();
?>
