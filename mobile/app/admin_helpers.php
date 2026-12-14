<?php
declare(strict_types=1);

function admin_order_status_presentation(string $status): array
{
    return [
        'waiting_provider' => ['Menunggu provider', 'is-warning'],
        'accepted' => ['Diterima', ''],
        'in_progress' => ['Sedang dikerjakan', ''],
        'completed' => ['Selesai', 'is-done'],
        'cancelled' => ['Dibatalkan', 'is-closed'],
        'rejected' => ['Ditolak', 'is-closed'],
    ][$status] ?? ['Status tidak diketahui', 'is-warning'];
}

function admin_render_module_page(
    string $eyebrow,
    string $title,
    string $description,
    string $statusTitle,
    string $statusDescription,
    array $relatedLinks = []
): void {
?>
<div class="admin-module-page">
    <header class="admin-module-heading">
        <div>
            <span class="admin-eyebrow"><?= e($eyebrow) ?></span>
            <h1><?= e($title) ?></h1>
            <p><?= e($description) ?></p>
        </div>
    </header>

    <section class="admin-module-status" aria-labelledby="admin-module-status-title" role="status">
        <span class="admin-module-status-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M12 3 2.8 19a1.4 1.4 0 0 0 1.2 2h16a1.4 1.4 0 0 0 1.2-2L12 3Z"/><path d="M12 9v4m0 3h.01"/></svg>
        </span>
        <div class="admin-module-status-copy">
            <span class="admin-module-status-label">Informasi modul</span>
            <h2 id="admin-module-status-title"><?= e($statusTitle) ?></h2>
            <p><?= e($statusDescription) ?></p>
        </div>
    </section>

    <?php if ($relatedLinks !== []): ?>
        <section class="admin-module-related" aria-labelledby="admin-module-related-title">
            <header>
                <span class="admin-eyebrow">Navigasi</span>
                <h2 id="admin-module-related-title">Halaman terkait</h2>
            </header>
            <div class="admin-module-links">
                <?php foreach ($relatedLinks as [$label, $href, $copy]): ?>
                    <a class="admin-module-link" href="<?= e($href) ?>">
                        <span class="admin-module-link-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </span>
                        <span class="admin-module-link-copy">
                            <strong><?= e($label) ?></strong>
                            <small><?= e($copy) ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>
<?php
}
