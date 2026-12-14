<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Rating & ulasan', 'admin');

admin_render_module_page(
    'Reputasi layanan',
    'Rating & Ulasan',
    'Pantau masukan pelanggan terkait layanan provider.',
    'Ulasan belum ditampilkan',
    'Halaman ini belum mengambil rating dan ulasan dari database. Belum ada penilaian atau konten contoh yang disajikan sebagai data nyata.',
    [
        ['Data provider', '/public/admin/pengguna.php?role=provider', 'Buka area pengelolaan akun provider.'],
        ['Data pesanan', '/public/admin/pesanan.php', 'Lihat pesanan yang tercatat di platform.'],
    ]
);
page_end();
?>
