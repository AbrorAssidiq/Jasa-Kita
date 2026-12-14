<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Laporan pesanan', 'admin');

admin_render_module_page(
    'Analisis operasional',
    'Laporan pesanan',
    'Tinjau volume pesanan dan perubahan status dalam periode tertentu.',
    'Data laporan pesanan belum tersedia',
    'Laporan belum mengambil data pesanan untuk dihitung. Ringkasan dan grafik akan ditampilkan setelah sumber data laporan tersedia.',
    [
        ['Semua laporan', '/public/admin/laporan.php', 'Kembali ke pusat laporan.'],
        ['Data pesanan', '/public/admin/pesanan.php', 'Buka daftar pesanan yang tercatat.'],
    ]
);
page_end();
?>
