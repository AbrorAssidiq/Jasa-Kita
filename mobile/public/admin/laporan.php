<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Laporan platform', 'admin');

admin_render_module_page(
    'Analisis platform',
    'Laporan',
    'Tinjau ringkasan operasional dan keuangan Jasa Kita.',
    'Ringkasan laporan belum tersedia',
    'Halaman ini belum menghitung laporan dari data operasional. Grafik dan angka tidak ditampilkan sebelum sumber datanya tersedia.',
    [
        ['Laporan pesanan', '/public/admin/laporan-pesanan.php', 'Tinjau ringkasan volume dan status pesanan.'],
        ['Laporan keuangan', '/public/admin/laporan-keuangan.php', 'Tinjau ringkasan transaksi dan komisi.'],
    ]
);
page_end();
?>
