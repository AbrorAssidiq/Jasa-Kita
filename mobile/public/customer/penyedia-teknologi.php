<?php
require_once __DIR__ . '/../../app/layout.php';
require_role('customer');

$providers = [];
$locations = [];
$databaseError = '';
$filterError = '';
$searchTerm = '';
$selectedLocation = '';
$nearestMode = false;
$nearestCoordinates = null;
$csrfSessionKey = 'nearby_providers_csrf';

$filters = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
$nearestMode = $_SERVER['REQUEST_METHOD'] === 'POST'
    && ($filters['action'] ?? '') === 'nearest';

if (empty($_SESSION[$csrfSessionKey]) || !is_string($_SESSION[$csrfSessionKey])) {
    $_SESSION[$csrfSessionKey] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION[$csrfSessionKey];

$rawSearch = $filters['q'] ?? '';
if (!is_string($rawSearch)) {
    $filterError = 'Kata kunci pencarian tidak valid.';
} else {
    $searchTerm = trim($rawSearch);
}

if (!is_string($filters['location'] ?? '')) {
    $filterError = 'Lokasi yang dipilih tidak valid.';
} else {
    $selectedLocation = trim($filters['location'] ?? '');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $filters['csrf_token'] ?? '';
    $rawLatitude = $filters['latitude'] ?? '';
    $rawLongitude = $filters['longitude'] ?? '';

    if (!$nearestMode || !is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $filterError = 'Permintaan lokasi tidak valid. Muat ulang halaman lalu coba kembali.';
    } elseif (!is_string($rawLatitude) || !is_string($rawLongitude)) {
        $filterError = 'Koordinat lokasi tidak valid.';
    } else {
        $latitude = filter_var($rawLatitude, FILTER_VALIDATE_FLOAT);
        $longitude = filter_var($rawLongitude, FILTER_VALIDATE_FLOAT);
        if (
            $latitude === false
            || $longitude === false
            || $latitude < -90
            || $latitude > 90
            || $longitude < -180
            || $longitude > 180
        ) {
            $filterError = 'Koordinat lokasi tidak valid. Aktifkan lokasi perangkat lalu coba kembali.';
        } else {
            $nearestCoordinates = [
                'latitude' => $latitude,
                'longitude' => $longitude,
            ];
        }
    }
}

if ($pdo instanceof PDO) {
    $locations = $pdo->query(
        "SELECT DISTINCT provider.location
         FROM users AS provider
         JOIN services AS service ON service.provider_id = provider.id
         JOIN categories AS category ON category.id = service.category_id
         WHERE provider.role = 'provider'
           AND provider.provider_status = 'approved'
           AND service.status = 'active'
           AND category.slug = 'teknologi'
           AND provider.location IS NOT NULL
           AND TRIM(provider.location) <> ''
         ORDER BY provider.location"
    )->fetchAll(PDO::FETCH_COLUMN);

    if ($selectedLocation !== '' && !in_array($selectedLocation, $locations, true)) {
        $filterError = 'Lokasi yang dipilih tidak tersedia.';
    }

    if ($filterError === '') {
        $conditions = [
            "provider.role = 'provider'",
            "provider.provider_status = 'approved'",
            "service.status = 'active'",
            "category.slug = 'teknologi'",
            'service.id = (
                SELECT MIN(active_service.id)
                FROM services AS active_service
                JOIN categories AS active_category ON active_category.id = active_service.category_id
                WHERE active_service.provider_id = provider.id
                  AND active_service.status = \'active\'
                  AND active_category.slug = \'teknologi\'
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
        if ($selectedLocation !== '') {
            $conditions[] = 'provider.location = :location';
            $parameters['location'] = $selectedLocation;
        }

        $distanceSelection = 'NULL AS distance_km';
        $nearestPointJoin = '';
        if ($nearestMode && $nearestCoordinates !== null) {
            $nearestPointJoin = '
             CROSS JOIN (
                 SELECT
                     CAST(:customer_latitude AS DECIMAL(10,7)) AS latitude,
                     CAST(:customer_longitude AS DECIMAL(10,7)) AS longitude
             ) AS nearest_point';
            $distanceSelection = 'CASE
                WHEN provider.latitude IS NULL OR provider.longitude IS NULL THEN NULL
                ELSE 6371 * 2 * ASIN(SQRT(
                    POWER(SIN(RADIANS(provider.latitude - nearest_point.latitude) / 2), 2)
                    + COS(RADIANS(nearest_point.latitude))
                    * COS(RADIANS(provider.latitude))
                    * POWER(SIN(RADIANS(provider.longitude - nearest_point.longitude) / 2), 2)
                ))
            END AS distance_km';
            $parameters['customer_latitude'] = $nearestCoordinates['latitude'];
            $parameters['customer_longitude'] = $nearestCoordinates['longitude'];
        }

        $orderBy = $nearestMode
            ? 'distance_km IS NULL, distance_km, COALESCE(NULLIF(provider.business_name, \'\'), provider.name), service.title'
            : 'COALESCE(NULLIF(provider.business_name, \'\'), provider.name)';
        $providerQuery = $pdo->prepare(
            "SELECT COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name,
                    provider.location,
                    service.title AS service_title, service.description,
                    service.base_price,
                    CASE WHEN provider.email LIKE '%@example.test' THEN 1 ELSE 0 END AS is_demo,
                    $distanceSelection
             FROM users AS provider
             JOIN services AS service ON service.provider_id = provider.id
             JOIN categories AS category ON category.id = service.category_id
             $nearestPointJoin
             WHERE " . implode(' AND ', $conditions) . "
             ORDER BY $orderBy
             LIMIT 10"
        );
        $providerQuery->execute($parameters);
        $providers = $providerQuery->fetchAll();
    }
} else {
    $databaseError = 'Data provider tidak dapat dimuat. Periksa koneksi database.';
}

page_start('Provider teknologi', 'customer', 'Kategori', 'home-service-providers-page');
section_heading(
    'TEKNOLOGI',
    'Provider teknologi',
    'Temukan hingga 10 provider untuk komputer, perangkat, jaringan, dan kebutuhan teknologi lainnya.'
);
?>
<div class="service-search-layout">
    <form class="service-filter-form" method="get" action="/public/customer/penyedia-teknologi.php">
        <div class="service-search-control service-search-control-wide">
            <label for="customer-technology-search">Cari nama provider atau jenis layanan</label>
            <div class="service-search-input">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
                <input
                    id="customer-technology-search"
                    name="q"
                    type="search"
                    value="<?= e($searchTerm) ?>"
                    placeholder="Contoh: komputer, jaringan, printer..."
                >
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </div>
        <div class="service-search-control">
            <label for="customer-technology-location">Filter lokasi</label>
            <select id="customer-technology-location" name="location">
                <option value="">Semua lokasi</option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?= e($location) ?>" <?= $selectedLocation === $location ? 'selected' : '' ?>>
                        <?= e($location) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="service-filter-actions">
            <button class="btn btn-primary" type="submit">Terapkan filter</button>
            <a href="/public/customer/penyedia-teknologi.php">Atur ulang</a>
        </div>
    </form>

    <div class="service-nearby-control">
        <form id="provider-nearby-form" method="post">
            <input type="hidden" name="action" value="nearest">
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
            <input type="hidden" name="q" value="<?= e($searchTerm) ?>">
            <input type="hidden" name="location" value="<?= e($selectedLocation) ?>">
            <input type="hidden" name="latitude" id="customer-latitude">
            <input type="hidden" name="longitude" id="customer-longitude">
            <button class="btn btn-outline" id="provider-nearby-button" type="button">
                Cari provider terdekat
            </button>
        </form>
        <div>
            <p class="service-nearby-help">
                Izinkan akses lokasi untuk mengurutkan provider berdasarkan perkiraan jarak garis lurus.
                Provider demo masih menggunakan titik tengah kota.
            </p>
            <p class="service-nearby-status" id="provider-nearby-status" role="status" aria-live="polite">
                <?php if ($nearestMode && $filterError === ''): ?>
                    Diurutkan dari yang terdekat. Jarak merupakan perkiraan garis lurus.
                <?php endif; ?>
            </p>
        </div>
    </div>

<section class="service-search-results" aria-labelledby="customer-technology-providers-title">
    <div class="service-results-heading">
        <div>
            <h2 id="customer-technology-providers-title">Daftar provider</h2>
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
            <p>Coba kata kunci lain untuk melihat provider teknologi.</p>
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
                            <span>Teknologi</span>
                            <?php if (!empty($provider['location'])): ?>
                                <span>📍 <?= e($provider['location']) ?></span>
                            <?php endif; ?>
                            <?php if ($nearestMode): ?>
                                <?php if ($provider['distance_km'] !== null): ?>
                                    <span class="service-provider-distance">
                                        ~<?= e(number_format((float) $provider['distance_km'], 1, ',', '.')) ?> km dari Anda
                                    </span>
                                <?php else: ?>
                                    <span class="service-provider-distance service-provider-distance-unavailable">
                                        Lokasi GPS provider belum tersedia
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                            <strong>Mulai Rp <?= e(number_format((float) $provider['base_price'], 0, ',', '.')) ?></strong>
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
