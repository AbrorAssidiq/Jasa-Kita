<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Pengaduan', 'admin');

admin_render_module_page(
    'Layanan bantuan',
    'Pengaduan',
    'Tinjau pesan dan laporan yang masuk dari pengguna.',
    'Kotak masuk belum ditampilkan',
    'Halaman ini belum mengambil pesan atau pengaduan dari database. Belum ada laporan pengguna yang ditampilkan sebagai data nyata.',
    [
        ['Data pesanan', '/public/admin/pesanan.php', 'Buka pesanan untuk memeriksa konteks layanan.'],
        ['Data pelanggan', '/public/admin/pengguna.php?role=customer', 'Buka area pengelolaan pelanggan.'],
    ]
);
page_end();
?>
