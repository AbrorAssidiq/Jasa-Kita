<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');

$searchTerm = '';
$selectedCategory = '';
$selectedLocation = '';
$filterError = '';
$databaseError = '';
$categories = [];
$locations = [];
$services = [];

$rawSearch = $_GET['q'] ?? '';
if (!is_string($rawSearch)) {
    $filterError = 'Kata kunci pencarian tidak valid.';
} else {
    $searchTerm = trim($rawSearch);
}

$rawCategory = $_GET['category'] ?? '';
if (!is_string($rawCategory)) {
    $filterError = 'Kategori yang dipilih tidak valid.';
} elseif ($rawCategory !== '') {
    if (!ctype_digit($rawCategory) || (int) $rawCategory < 1) {
        $filterError = 'Kategori yang dipilih tidak valid.';
    } else {
        $selectedCategory = (string) (int) $rawCategory;
    }
}

$rawLocation = $_GET['location'] ?? '';
if (!is_string($rawLocation)) {
    $filterError = 'Lokasi yang dipilih tidak valid.';
} else {
    $selectedLocation = trim($rawLocation);
}

if ($pdo instanceof PDO) {
    $categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
    $locations = $pdo->query(
        "SELECT DISTINCT provider.location
         FROM users AS provider
         JOIN services AS service ON service.provider_id = provider.id
         WHERE provider.role = 'provider'
           AND provider.provider_status = 'approved'
           AND service.status = 'active'
           AND provider.location IS NOT NULL
           AND TRIM(provider.location) <> ''
         ORDER BY provider.location"
    )->fetchAll(PDO::FETCH_COLUMN);

    $categoryIds = array_map(
        static fn(array $category): string => (string) $category['id'],
        $categories
    );
    if ($selectedCategory !== '' && !in_array($selectedCategory, $categoryIds, true)) {
        $filterError = 'Kategori yang dipilih tidak tersedia.';
    }
    if ($selectedLocation !== '' && !in_array($selectedLocation, $locations, true)) {
        $filterError = 'Lokasi yang dipilih tidak tersedia.';
    }

    if ($filterError === '') {
        $conditions = [
            "provider.role = 'provider'",
            "provider.provider_status = 'approved'",
            "service.status = 'active'",
        ];
        $parameters = [];

        if ($searchTerm !== '') {
            $conditions[] = "(provider.name LIKE :provider_name ESCAPE '!'
                OR provider.business_name LIKE :provider_business_name ESCAPE '!'
                OR service.title LIKE :service_title ESCAPE '!'
                OR category.name LIKE :category_name ESCAPE '!')";
            $escapedSearch = strtr($searchTerm, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $searchPattern = '%' . $escapedSearch . '%';
            $parameters['provider_name'] = $searchPattern;
            $parameters['provider_business_name'] = $searchPattern;
            $parameters['service_title'] = $searchPattern;
            $parameters['category_name'] = $searchPattern;
        }
        if ($selectedCategory !== '') {
            $conditions[] = 'service.category_id = :category_id';
            $parameters['category_id'] = (int) $selectedCategory;
        }
        if ($selectedLocation !== '') {
            $conditions[] = 'provider.location = :location';
            $parameters['location'] = $selectedLocation;
        }

        $serviceQuery = $pdo->prepare(
            "SELECT COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name,
                    provider.email, provider.location,
                    service.title AS service_title, service.description,
                    service.base_price, category.name AS category_name,
                    CASE WHEN provider.email LIKE '%@example.test' THEN 1 ELSE 0 END AS is_demo
             FROM users AS provider
             JOIN services AS service ON service.provider_id = provider.id
             LEFT JOIN categories AS category ON category.id = service.category_id
             WHERE " . implode(' AND ', $conditions) . "
             ORDER BY COALESCE(NULLIF(provider.business_name, ''), provider.name), service.title
             LIMIT 50"
        );
        $serviceQuery->execute($parameters);
        $services = $serviceQuery->fetchAll();
    }
} else {
    $databaseError = 'Data layanan tidak dapat dimuat. Periksa koneksi database.';
}

page_start('Kategori & Pencarian', 'customer', 'Kategori', 'service-search-page');
section_heading(
    'CARI LAYANAN',
    'Temukan penyedia jasa',
    'Cari layanan, pilih kategori, atau saring berdasarkan lokasi.'
);
?>
<div class="service-search-layout">
    <form class="service-filter-form" method="get" action="/public/customer/jelajahi-layanan.php">
        <div class="service-search-control service-search-control-wide">
            <label for="service-search">Cari layanan atau nama mitra</label>
            <div class="service-search-input">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input
                    id="service-search"
                    name="q"
                    type="search"
                    value="<?= e($searchTerm) ?>"
                    placeholder="Contoh: servis AC, kebersihan..."
                >
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </div>
        <div class="service-search-control">
            <label for="service-location">Lokasi</label>
            <select id="service-location" name="location">
                <option value="">Semua lokasi</option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?= e($location) ?>" <?= $selectedLocation === $location ? 'selected' : '' ?>>
                        <?= e($location) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="service-search-control">
            <label for="service-category">Kategori</label>
            <select id="service-category" name="category">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option
                        value="<?= e($category['id']) ?>"
                        <?= $selectedCategory === (string) $category['id'] ? 'selected' : '' ?>
                    ><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="service-filter-actions">
            <button class="btn btn-primary" type="submit">Terapkan filter</button>
            <a href="/public/customer/jelajahi-layanan.php">Atur ulang</a>
        </div>
    </form>

    <section class="service-search-results" aria-labelledby="service-results-title">
        <div class="service-results-heading">
            <div>
                <h2 id="service-results-title">Hasil pencarian</h2>
                <?php if ($databaseError === '' && $filterError === ''): ?>
                    <p><?= count($services) ?> layanan ditemukan</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($databaseError !== ''): ?>
            <div class="notice" role="alert"><?= e($databaseError) ?></div>
        <?php elseif ($filterError !== ''): ?>
            <div class="notice" role="alert"><?= e($filterError) ?></div>
        <?php elseif ($services === []): ?>
            <div class="service-empty-state">
                <strong>Belum ada layanan yang cocok</strong>
                <p>Coba ubah kata kunci, kategori, atau lokasi pencarian.</p>
            </div>
        <?php else: ?>
            <div class="service-result-list">
                <?php foreach ($services as $service): ?>
                    <article class="service-result-card">
                        <span class="service-result-avatar" aria-hidden="true">
                            <?= e(strtoupper(substr($service['provider_name'], 0, 1))) ?>
                        </span>
                        <div class="service-result-content">
                            <div class="service-result-title-row">
                                <div>
                                    <span class="service-result-provider"><?= e($service['provider_name']) ?></span>
                                    <h3><?= e($service['service_title']) ?></h3>
                                </div>
                                <?php if ($service['is_demo']): ?>
                                    <span class="home-provider-demo" aria-label="Akun contoh">Contoh</span>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($service['description'])): ?>
                                <p class="service-result-description"><?= e($service['description']) ?></p>
                            <?php endif; ?>
                            <div class="service-result-meta">
                                <span><?= e($service['category_name'] ?? 'Layanan jasa') ?></span>
                                <span>📍 <?= e($service['location'] ?: 'Lokasi belum ditentukan') ?></span>
                                <strong>Mulai Rp <?= e(number_format((float) $service['base_price'], 0, ',', '.')) ?></strong>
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
