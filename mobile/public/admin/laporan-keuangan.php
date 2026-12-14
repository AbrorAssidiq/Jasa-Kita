<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Laporan keuangan', 'admin');

admin_render_module_page(
    'Analisis keuangan',
    'Laporan keuangan',
    'Tinjau nilai transaksi dan komisi platform.',
    'Data laporan keuangan belum tersedia',
    'Laporan belum terhubung ke catatan pembayaran dan komisi. Nilai pesanan tidak digunakan sebagai pengganti transaksi pembayaran.',
    [
        ['Semua laporan', '/public/admin/laporan.php', 'Kembali ke pusat laporan.'],
        ['Transaksi', '/public/admin/pembayaran.php', 'Buka area pengelolaan transaksi.'],
    ]
);
page_end();
?>
