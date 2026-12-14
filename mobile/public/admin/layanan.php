<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Layanan Jasa', 'admin');

admin_render_module_page(
    'Katalog layanan',
    'Layanan Jasa',
    'Tinjau layanan yang ditawarkan provider di platform.',
    'Daftar layanan belum ditampilkan',
    'Halaman ini belum mengambil data layanan dari database. Belum ada daftar atau status publikasi yang ditampilkan sebagai data nyata.',
    [
        ['Kategori layanan', '/public/admin/kategori.php', 'Kelola pengelompokan layanan.'],
        ['Data provider', '/public/admin/pengguna.php?role=provider', 'Lihat area pengelolaan akun provider.'],
    ]
);
page_end();
?>
