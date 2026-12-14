<?php
require_once __DIR__ . '/../../app/layout.php';
require_once __DIR__ . '/../../app/admin_helpers.php';
require_role('admin');
page_start('Transaksi', 'admin');

admin_render_module_page(
    'Keuangan platform',
    'Transaksi',
    'Pantau catatan pembayaran, pengembalian dana, dan pendapatan platform.',
    'Data transaksi belum ditampilkan',
    'Halaman ini belum terhubung ke sumber data pembayaran. Nilai pesanan tidak ditampilkan sebagai bukti transaksi atau pembayaran.',
    [
        ['Data pesanan', '/public/admin/pesanan.php', 'Lihat status dan nilai pesanan yang tercatat.'],
        ['Pengembalian dana', '/public/admin/refund.php', 'Buka area pengelolaan refund.'],
        ['Pendapatan', '/public/admin/pendapatan.php', 'Buka ringkasan pendapatan platform.'],
    ]
);
page_end();
?>
