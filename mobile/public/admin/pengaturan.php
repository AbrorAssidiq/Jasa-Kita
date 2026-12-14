<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Pengaturan', 'admin');

admin_render_module_page(
    'Konfigurasi platform',
    'Pengaturan',
    'Kelola konfigurasi dasar untuk operasional Jasa Kita.',
    'Pengaturan belum dapat diubah',
    'Halaman ini belum terhubung ke penyimpanan konfigurasi. Tidak ada perubahan pengaturan yang diterapkan.'
);
page_end();
?>
