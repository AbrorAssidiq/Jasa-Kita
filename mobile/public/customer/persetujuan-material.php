<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');
page_start('Persetujuan material','customer','');
section_heading('CUSTOMER · JASA KITA','Setujui sebelum pembelian','Pembelian material dilakukan setelah persetujuan dan pembayaran terpisah.');
?>
<div class="grid">
    <article class="card" data-reveal>
        <div class="card-icon">✦
        </div>
        <h3>Status terkini
        </h3>
        <p>Pantau tahapan dan tindakan yang masih diperlukan.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">⌁
        </div>
        <h3>Informasi terpusat
        </h3>
        <p>Simpan detail pekerjaan dan komunikasi dalam satu ruang.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">✓
        </div>
        <h3>Transaksi tercatat
        </h3>
        <p>Pisahkan pembayaran jasa dan material.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
</div>
<div class="panel" data-reveal>
    <h3>Ruang informasi
    </h3>
    <p style="font-size:13px;color:#718096;line-height:1.8">Bagian ini disiapkan untuk menampilkan data dan tindakan khusus sesuai alur halaman. Data operasional belum diisi dengan contoh fiktif.
    </p>
    <div class="notice">Integrasi pembayaran, OTP, chat real-time, notifikasi, dan pencairan dana memerlukan layanan eksternal serta konfigurasi lanjutan.
    </div>
</div>
<?php
page_end();
?>