<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');
page_start('Beranda','customer','Dashboard','customer-home-page');
$categories = [
    ['Rumah & Bangunan', '🏠', 'rumah-bangunan'],
    ['Kebersihan', '🧹', 'kebersihan'],
    ['Teknologi', '💻', 'teknologi'],
    ['Kendaraan', '🚗', 'kendaraan'],
];
$categoryIds = [];
$providers = [];
$providerLoadError = '';
if ($pdo instanceof PDO) {
    $categoryQuery = $pdo->query('SELECT id, slug FROM categories');
    foreach ($categoryQuery->fetchAll() as $category) {
        $categoryIds[$category['slug']] = (int) $category['id'];
    }

    $providerQuery = $pdo->query(
        "SELECT provider.id, provider.name, service.title AS service_title,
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
?>
<div class="customer-home">
    <section class="home-greeting" data-reveal>
        <div>
            <span class="home-eyebrow">JASA KITA · PELANGGAN</span>
            <h1>Halo, <?= e(current_user()['name'] ?? 'Pelanggan') ?>!</h1>
            <p>Ada yang bisa kami bantu hari ini?</p>
        </div>
        <a class="home-notification" href="/public/customer/notifikasi.php" aria-label="Notifikasi">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                <path d="M10 21h4" />
            </svg>
        </a>
    </section>

    <section class="home-promo" data-reveal>
        <div class="home-promo-copy">
            <span>CEPAT · TERPERCAYA · PROFESIONAL</span>
            <h2>Solusi jasa di sekitar Anda</h2>
            <p>Temukan tenaga ahli yang tepat untuk kebutuhan sehari-hari.</p>
            <a href="/public/customer/jelajahi-layanan.php">Jelajahi layanan <span aria-hidden="true">→</span></a>
        </div>
        <img class="home-promo-image" src="/assets/img/hero-transparent.png" alt="" width="280" height="187">
    </section>

    <a class="home-search" href="/public/customer/jelajahi-layanan.php">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        </svg>
        <span>Cari layanan jasa...</span>
        <span class="home-search-action">Cari</span>
    </a>

    <section class="home-section" aria-labelledby="home-categories-title" data-reveal>
        <div class="home-section-heading">
            <h2 id="home-categories-title">Kategori jasa</h2>
            <a href="/public/customer/jelajahi-layanan.php">Lihat semua <span aria-hidden="true">›</span></a>
        </div>
        <div class="home-categories">
            <?php foreach ($categories as $index => [$label, $icon, $slug]): ?>
                <?php
                $categoryUrl = '/public/customer/jelajahi-layanan.php';
                if ($slug === 'rumah-bangunan') {
                    $categoryUrl = '/public/customer/penyedia-rumah.php';
                } elseif (isset($categoryIds[$slug])) {
                    $categoryUrl .= '?category=' . $categoryIds[$slug];
                }
                ?>
                <a class="home-category" href="<?= e($categoryUrl) ?>">
                    <span class="home-category-icon home-category-icon-<?= $index + 1 ?>" aria-hidden="true"><?= e($icon) ?></span>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section" aria-labelledby="home-providers-title" data-reveal>
        <div class="home-section-heading">
            <h2 id="home-providers-title">Penyedia jasa terbaik</h2>
            <a href="/public/customer/jelajahi-layanan.php">Lihat semua <span aria-hidden="true">›</span></a>
        </div>
        <?php if ($providerLoadError !== ''): ?>
            <div class="notice" role="alert"><?= e($providerLoadError) ?></div>
        <?php elseif ($providers === []): ?>
            <div class="home-provider-empty">
                <span class="home-provider-empty-icon" aria-hidden="true">⌕</span>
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
                                <?php endif; ?>
                            </div>
                            <span class="home-provider-category"><?= e($provider['category_name'] ?? 'Layanan jasa') ?></span>
                            <p><?= e($provider['service_title']) ?></p>
                            <strong class="home-provider-price">Mulai Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?></strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
<?php
page_end();
?>
