<?php
require_once __DIR__.'/../../app/layout.php';
require_once __DIR__.'/../../app/home_helpers.php';
require_role('customer');
page_start('Beranda','customer','Dashboard','customer-home-page');
$categories = [];
$providers = [];
$activeOrder = null;
$providerLoadError = '';
if ($pdo instanceof PDO) {
    $categories = $pdo->query('SELECT id, name, slug FROM categories ORDER BY name')->fetchAll();

    $providerQuery = $pdo->query(
        "SELECT provider.id, COALESCE(NULLIF(provider.business_name, ''), provider.name) AS name,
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

    $activeOrderQuery = $pdo->prepare(
        "SELECT order_record.id, order_record.status,
                service.title AS service_title,
                COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name
         FROM orders AS order_record
         JOIN services AS service ON service.id = order_record.service_id
         JOIN users AS provider ON provider.id = order_record.provider_id
         WHERE order_record.customer_id = ?
           AND order_record.status IN ('waiting_provider', 'accepted', 'in_progress')
         ORDER BY order_record.created_at DESC, order_record.id DESC
         LIMIT 1"
    );
    $activeOrderQuery->execute([(int) (current_user()['id'] ?? 0)]);
    $activeOrder = $activeOrderQuery->fetch() ?: null;
} else {
    $providerLoadError = 'Data penyedia jasa tidak dapat dimuat. Periksa koneksi database.';
}
?>
<div class="customer-home">
    <section class="home-greeting" data-reveal>
        <div>
            <span class="home-eyebrow">JASA KITA · PELANGGAN</span>
            <h1>Halo, <?= e(current_user()['name'] ?? 'Pelanggan') ?>!</h1>
            <p><?= $activeOrder ? 'Pantau pesanan Anda atau temukan jasa untuk kebutuhan berikutnya.' : 'Temukan penyedia yang sesuai dengan kebutuhan Anda.' ?></p>
        </div>
        <a class="home-notification" href="/public/customer/notifikasi.php" aria-label="Notifikasi">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" />
                <path d="M10 21h4" />
            </svg>
        </a>
    </section>

    <form class="home-search" method="get" action="/public/customer/jelajahi-layanan.php" role="search">
        <svg viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
        </svg>
        <input type="search" name="q" placeholder="Contoh: servis AC, katering, pindahan" aria-label="Cari layanan jasa">
        <button class="home-search-action" type="submit">Cari</button>
    </form>

    <?php if ($activeOrder): ?>
        <?php
        $orderStatusLabels = [
            'waiting_provider' => 'Menunggu konfirmasi',
            'accepted' => 'Pesanan diterima',
            'in_progress' => 'Sedang dikerjakan',
        ];
        ?>
        <section class="customer-active-order" aria-labelledby="customer-active-order-title" data-reveal>
            <div class="customer-active-order-heading">
                <h2 id="customer-active-order-title">Pesanan aktif</h2>
                <span><?= e($orderStatusLabels[$activeOrder['status']] ?? 'Dalam proses') ?></span>
            </div>
            <strong><?= e($activeOrder['service_title']) ?></strong>
            <p><?= e($activeOrder['provider_name']) ?></p>
            <a href="/public/customer/pesanan.php">Lihat perkembangan pesanan <span aria-hidden="true">→</span></a>
        </section>
    <?php else: ?>
        <section class="customer-next-step" data-reveal>
            <div>
                <strong>Belum ada pesanan aktif</strong>
                <p>Cari layanan dan bandingkan penyedia sebelum memesan.</p>
            </div>
            <a href="/public/customer/jelajahi-layanan.php">Mulai mencari <span aria-hidden="true">→</span></a>
        </section>
    <?php endif; ?>

    <section class="home-section" aria-labelledby="home-categories-title" data-reveal>
        <div class="home-section-heading">
            <div>
                <span class="home-eyebrow">PILIH KEBUTUHAN</span>
                <h2 id="home-categories-title">Jelajahi kategori jasa</h2>
            </div>
            <a href="/public/customer/jelajahi-layanan.php">Lihat semua <span aria-hidden="true">›</span></a>
        </div>
        <?php if ($categories === []): ?>
            <div class="notice" role="alert">Kategori layanan belum dapat dimuat. Periksa koneksi database.</div>
        <?php else: ?>
        <div class="home-categories">
            <?php foreach ($categories as $category): ?>
                <?php
                $categoryUrl = '/public/customer/jelajahi-layanan.php';
                if ($category['slug'] === 'rumah-bangunan') {
                    $categoryUrl = '/public/customer/penyedia-rumah.php';
                } elseif ($category['slug'] === 'kebersihan') {
                    $categoryUrl = '/public/customer/penyedia-kebersihan.php';
                } elseif ($category['slug'] === 'teknologi') {
                    $categoryUrl = '/public/customer/penyedia-teknologi.php';
                } elseif ($category['slug'] === 'kendaraan') {
                    $categoryUrl = '/public/customer/penyedia-kendaraan.php';
                } else {
                    $categoryUrl .= '?category=' . (int) $category['id'];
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

    <section class="home-section" aria-labelledby="home-providers-title" data-reveal>
        <div class="home-section-heading">
            <h2 id="home-providers-title">Layanan dari penyedia</h2>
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
                        <span class="home-provider-avatar"><?= homepage_category_icon($provider['category_slug'] ?? '') ?></span>
                        <div class="home-provider-info">
                            <div class="home-provider-heading">
                                <h3><?= e($provider['name']) ?></h3>
                                <?php if ($provider['is_demo']): ?>
                                    <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                                <?php else: ?>
                                    <span class="home-provider-verified">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6" /></svg>
                                        Terverifikasi
                                    </span>
                                <?php endif; ?>
                            </div>
                            <span class="home-provider-category"><?= e($provider['category_name'] ?? 'Layanan jasa') ?></span>
                            <span class="home-provider-location">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                                <?= e($provider['location'] ?: 'Lokasi belum dicantumkan') ?>
                            </span>
                            <p><?= e($provider['service_title']) ?></p>
                            <div class="home-provider-footer">
                                <strong class="home-provider-price">Mulai Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?></strong>
                                <a class="home-provider-cta" href="/public/customer/jelajahi-layanan.php?q=<?= e(rawurlencode($provider['service_title'])) ?>">Lihat layanan</a>
                            </div>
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
