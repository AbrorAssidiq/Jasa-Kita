<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');

$role = ($_GET['role'] ?? '') === 'provider' ? 'provider' : 'customer';
$accountType = $role === 'provider' ? 'Provider' : 'Pelanggan';
$pageTitle = 'Data ' . $accountType;
$providerServices = [];
$providerCategories = [];
$providerLocations = [];
$providerSearch = '';
$providerCategory = '';
$providerLocation = '';
$providerFilterError = '';
$providerDatabaseError = '';

page_start($pageTitle, 'admin');

if ($role === 'provider') {
    $rawSearch = $_GET['q'] ?? '';
    if (!is_string($rawSearch)) {
        $providerFilterError = 'Kata kunci pencarian tidak valid.';
    } else {
        $providerSearch = trim($rawSearch);
    }

    $rawCategory = $_GET['category'] ?? '';
    if (!is_string($rawCategory)) {
        $providerFilterError = 'Kategori yang dipilih tidak valid.';
    } elseif ($rawCategory !== '') {
        if (!ctype_digit($rawCategory) || (int) $rawCategory < 1) {
            $providerFilterError = 'Kategori yang dipilih tidak valid.';
        } else {
            $providerCategory = (string) (int) $rawCategory;
        }
    }

    $rawLocation = $_GET['location'] ?? '';
    if (!is_string($rawLocation)) {
        $providerFilterError = 'Lokasi yang dipilih tidak valid.';
    } else {
        $providerLocation = trim($rawLocation);
    }

    if (!($pdo instanceof PDO)) {
        $providerDatabaseError = 'Database belum terhubung. Provider tidak dapat dimuat.';
    } else {
        try {
            $providerCategories = $pdo->query(
                'SELECT id, name FROM categories ORDER BY name'
            )->fetchAll();
            $providerLocations = $pdo->query(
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
                $providerCategories
            );
            if (
                $providerCategory !== ''
                && !in_array($providerCategory, $categoryIds, true)
            ) {
                $providerFilterError = 'Kategori yang dipilih tidak tersedia.';
            }
            if (
                $providerLocation !== ''
                && !in_array($providerLocation, $providerLocations, true)
            ) {
                $providerFilterError = 'Lokasi yang dipilih tidak tersedia.';
            }

            if ($providerFilterError === '') {
                $conditions = [
                    "provider.role = 'provider'",
                    "provider.provider_status = 'approved'",
                    "service.status = 'active'",
                ];
                $parameters = [];

                if ($providerSearch !== '') {
                    $conditions[] = "(provider.name LIKE :provider_name ESCAPE '!'
                        OR provider.business_name LIKE :provider_business_name ESCAPE '!'
                        OR service.title LIKE :service_title ESCAPE '!'
                        OR category.name LIKE :category_name ESCAPE '!')";
                    $escapedSearch = strtr(
                        $providerSearch,
                        ['!' => '!!', '%' => '!%', '_' => '!_']
                    );
                    $searchPattern = '%' . $escapedSearch . '%';
                    $parameters['provider_name'] = $searchPattern;
                    $parameters['provider_business_name'] = $searchPattern;
                    $parameters['service_title'] = $searchPattern;
                    $parameters['category_name'] = $searchPattern;
                }
                if ($providerCategory !== '') {
                    $conditions[] = 'service.category_id = :category_id';
                    $parameters['category_id'] = (int) $providerCategory;
                }
                if ($providerLocation !== '') {
                    $conditions[] = 'provider.location = :location';
                    $parameters['location'] = $providerLocation;
                }

                $providerQuery = $pdo->prepare(
                    "SELECT provider.id AS provider_id,
                            provider.name AS account_name,
                            COALESCE(NULLIF(provider.business_name, ''), provider.name) AS provider_name,
                            provider.email, provider.phone, provider.location,
                            service.title AS service_title, service.description,
                            service.base_price, category.name AS category_name,
                            CASE WHEN provider.email LIKE '%@example.test' THEN 1 ELSE 0 END AS is_demo
                     FROM users AS provider
                     JOIN services AS service ON service.provider_id = provider.id
                     LEFT JOIN categories AS category ON category.id = service.category_id
                     WHERE " . implode(' AND ', $conditions) . "
                     ORDER BY COALESCE(NULLIF(provider.business_name, ''), provider.name),
                              service.title
                     LIMIT 50"
                );
                $providerQuery->execute($parameters);
                $providerServices = $providerQuery->fetchAll();
            }
        } catch (PDOException $exception) {
            error_log('Unable to load Admin provider data: ' . $exception->getMessage());
            $providerServices = [];
            $providerCategories = [];
            $providerLocations = [];
            $providerDatabaseError = 'Data provider belum dapat dimuat. Periksa koneksi database.';
        }
    }

    $providerCount = count(array_unique(array_column($providerServices, 'provider_id')));
    ?>
    <div class="admin-provider-page">
        <header class="admin-module-heading">
            <div>
                <span class="admin-eyebrow">Katalog layanan</span>
                <h1>Data Provider</h1>
                <p>Provider disetujui dengan layanan aktif, sesuai katalog pencarian pelanggan.</p>
            </div>
        </header>

        <section class="admin-provider-panel" aria-label="Daftar provider aktif">
            <form class="admin-provider-filters" method="get" action="/public/admin/pengguna.php">
                <input type="hidden" name="role" value="provider">
                <label class="admin-provider-search" for="provider-search">
                    <span>Cari provider atau layanan</span>
                    <input
                        id="provider-search"
                        type="search"
                        name="q"
                        value="<?= e($providerSearch) ?>"
                        placeholder="Nama provider, layanan, atau kategori"
                    >
                </label>
                <label for="provider-location">
                    <span>Lokasi</span>
                    <select id="provider-location" name="location">
                        <option value="">Semua lokasi</option>
                        <?php foreach ($providerLocations as $location): ?>
                            <option value="<?= e($location) ?>" <?= $providerLocation === $location ? 'selected' : '' ?>>
                                <?= e($location) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label for="provider-category">
                    <span>Kategori</span>
                    <select id="provider-category" name="category">
                        <option value="">Semua kategori</option>
                        <?php foreach ($providerCategories as $category): ?>
                            <option
                                value="<?= e($category['id']) ?>"
                                <?= $providerCategory === (string) $category['id'] ? 'selected' : '' ?>
                            ><?= e($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="admin-provider-filter-actions">
                    <button class="admin-order-button" type="submit">Terapkan</button>
                    <a class="admin-order-reset" href="/public/admin/pengguna.php?role=provider">Reset</a>
                </div>
            </form>

            <div class="admin-provider-results-heading">
                <div>
                    <h2>Provider aktif</h2>
                    <?php if ($providerDatabaseError === '' && $providerFilterError === ''): ?>
                        <p><?= count($providerServices) ?> layanan dari <?= $providerCount ?> provider</p>
                    <?php endif; ?>
                </div>
                <span class="admin-provider-source">Disetujui · layanan aktif</span>
            </div>

            <?php if ($providerDatabaseError !== ''): ?>
                <div class="admin-alert" role="alert"><?= e($providerDatabaseError) ?></div>
            <?php elseif ($providerFilterError !== ''): ?>
                <div class="admin-alert" role="alert"><?= e($providerFilterError) ?></div>
            <?php elseif ($providerServices === []): ?>
                <div class="admin-provider-empty">
                    <strong>Provider aktif belum ditemukan</strong>
                    <span>Coba ubah kata kunci, lokasi, atau kategori.</span>
                </div>
            <?php else: ?>
                <div class="admin-provider-table-wrap">
                    <table class="admin-provider-table">
                        <thead>
                            <tr>
                                <th scope="col">Provider</th>
                                <th scope="col">Layanan</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Harga mulai</th>
                                <th scope="col">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($providerServices as $service): ?>
                                <?php $providerInitial = strtoupper(substr((string) $service['provider_name'], 0, 1)); ?>
                                <tr>
                                    <td>
                                        <div class="admin-provider-identity">
                                            <span class="admin-provider-avatar" aria-hidden="true"><?= e($providerInitial) ?></span>
                                            <span class="admin-provider-identity-copy">
                                                <strong><?= e($service['provider_name']) ?></strong>
                                                <?php if ($service['account_name'] !== $service['provider_name']): ?>
                                                    <small>Akun: <?= e($service['account_name']) ?></small>
                                                <?php endif; ?>
                                                <small><?= e($service['email']) ?></small>
                                                <?php if ($service['phone']): ?>
                                                    <small><?= e($service['phone']) ?></small>
                                                <?php endif; ?>
                                            </span>
                                            <?php if ($service['is_demo']): ?>
                                                <span class="admin-provider-demo">Contoh</span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <strong class="admin-provider-service-title"><?= e($service['service_title']) ?></strong>
                                        <?php if ($service['description']): ?>
                                            <small class="admin-provider-service-description"><?= e($service['description']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($service['category_name'] ?? 'Layanan jasa') ?></td>
                                    <td><?= e($service['location'] ?: 'Belum ditentukan') ?></td>
                                    <td class="admin-provider-price">
                                        Rp <?= e(number_format((float) $service['base_price'], 0, ',', '.')) ?>
                                    </td>
                                    <td><span class="admin-provider-active">Tayang</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
    <?php
} else {
    admin_render_module_page(
        'Pengelolaan akun',
        $pageTitle,
        'Tinjau dan kelola akun pelanggan pada platform Jasa Kita.',
        'Daftar akun belum ditampilkan',
        'Halaman ini belum mengambil data akun dari database. Tidak ada akun contoh atau angka yang ditampilkan sebagai data nyata.',
        [
            ['Data provider', '/public/admin/pengguna.php?role=provider', 'Lihat provider yang tampil di katalog layanan.'],
            ['Verifikasi provider', '/public/admin/verifikasi.php', 'Tinjau akun provider yang diajukan.'],
        ]
    );
}
page_end();
?>
