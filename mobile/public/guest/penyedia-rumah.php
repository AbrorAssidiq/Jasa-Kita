<?php
require_once __DIR__ . '/../../app/layout.php';

$providers = [];
$databaseError = '';
$filterError = '';
$searchTerm = '';

$rawSearch = $_GET['q'] ?? '';
if (!is_string($rawSearch)) {
    $filterError = 'Kata kunci pencarian tidak valid.';
} else {
    $searchTerm = trim($rawSearch);
}

if ($pdo instanceof PDO) {
    if ($filterError === '') {
        $conditions = [
            "provider.role = 'provider'",
            "provider.provider_status = 'approved'",
            "service.status = 'active'",
            "category.slug = 'rumah-bangunan'",
            'service.id = (
                SELECT MIN(active_service.id)
                FROM services AS active_service
                JOIN categories AS active_category ON active_category.id = active_service.category_id
                WHERE active_service.provider_id = provider.id
                  AND active_service.status = \'active\'
                  AND active_category.slug = \'rumah-bangunan\'
            )',
        ];
        $parameters = [];

        if ($searchTerm !== '') {
            $conditions[] = "(provider.name LIKE :provider_name ESCAPE '!'
                OR provider.business_name LIKE :provider_business_name ESCAPE '!'
                OR service.title LIKE :service_title ESCAPE '!'
                OR service.description LIKE :service_description ESCAPE '!')";
            $escapedSearch = strtr($searchTerm, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $searchPattern = '%' . $escapedSearch . '%';
            $parameters['provider_name'] = $searchPattern;
            $parameters['provider_business_name'] = $searchPattern;
            $parameters['service_title'] = $searchPattern;
            $parameters['service_description'] = $searchPattern;
        }

        $providerQuery = $pdo->prepare(
            "SELECT COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name,
                    provider.location,
                    service.title AS service_title, service.description,
                    service.base_price,
                    CASE WHEN provider.email LIKE '%@example.test' THEN 1 ELSE 0 END AS is_demo
             FROM users AS provider
             JOIN services AS service ON service.provider_id = provider.id
             JOIN categories AS category ON category.id = service.category_id
             WHERE " . implode(' AND ', $conditions) . "
             ORDER BY COALESCE(NULLIF(provider.business_name, ''), provider.name)
             LIMIT 10"
        );
        $providerQuery->execute($parameters);
        $providers = $providerQuery->fetchAll();
    }
} else {
    $databaseError = 'Data provider tidak dapat dimuat. Periksa koneksi database.';
}

page_start('Provider perbaikan rumah', 'guest', 'Beranda', 'home-service-providers-page');
section_heading(
    'RUMAH & BANGUNAN',
    'Provider perbaikan rumah',
    'Temukan hingga 10 provider berbeda untuk AC, pipa, listrik, atap, dan kebutuhan rumah lainnya.'
);
?>
<form class="service-filter-form guest-provider-search" method="get" action="/public/guest/penyedia-rumah.php">
    <div class="service-search-control service-search-control-wide">
        <label for="guest-provider-search">Cari nama provider atau jenis layanan</label>
        <div class="service-search-input">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="7" />
                <path d="m20 20-4-4" />
            </svg>
            <input
                id="guest-provider-search"
                name="q"
                type="search"
                value="<?= e($searchTerm) ?>"
                placeholder="Contoh: AC, pipa, listrik..."
            >
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </div>
    <?php if ($searchTerm !== ''): ?>
        <div class="service-filter-actions">
            <a href="/public/guest/penyedia-rumah.php">Tampilkan semua provider</a>
        </div>
    <?php endif; ?>
</form>

<section class="service-search-results" aria-labelledby="guest-home-providers-title">
    <div class="service-results-heading">
        <div>
            <h2 id="guest-home-providers-title">Daftar provider</h2>
            <?php if ($databaseError === '' && $filterError === ''): ?>
                <p><?= count($providers) ?> provider ditemukan</p>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($databaseError !== ''): ?>
        <div class="notice" role="alert"><?= e($databaseError) ?></div>
    <?php elseif ($filterError !== ''): ?>
        <div class="notice" role="alert"><?= e($filterError) ?></div>
    <?php elseif ($providers === []): ?>
        <div class="service-empty-state">
            <strong>Provider tidak ditemukan</strong>
            <p>Coba kata kunci lain untuk melihat provider perbaikan rumah.</p>
        </div>
    <?php else: ?>
        <div class="service-result-list">
            <?php foreach ($providers as $provider): ?>
                <article class="service-result-card">
                    <span class="service-result-avatar" aria-hidden="true">
                        <?= e(strtoupper(substr($provider['provider_name'], 0, 1))) ?>
                    </span>
                    <div class="service-result-content">
                        <div class="service-result-title-row">
                            <div>
                                <span class="service-result-provider"><?= e($provider['provider_name']) ?></span>
                                <h3><?= e($provider['service_title']) ?></h3>
                            </div>
                            <?php if ($provider['is_demo']): ?>
                                <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($provider['description'])): ?>
                            <p class="service-result-description"><?= e($provider['description']) ?></p>
                        <?php endif; ?>
                        <div class="service-result-meta">
                            <span>Rumah &amp; Bangunan</span>
                            <?php if (!empty($provider['location'])): ?>
                                <span>📍 <?= e($provider['location']) ?></span>
                            <?php endif; ?>
                            <strong>Mulai Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?></strong>
                        </div>
                        <a class="guest-service-action" href="/public/auth/login.php?role=customer">
                            Masuk untuk memesan
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php
page_end();
