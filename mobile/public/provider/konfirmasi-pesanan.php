<?php
require_once __DIR__.'/../../app/layout.php';
require_role('provider');
page_start('Konfirmasi pesanan','provider','Pesanan');
section_heading('PROVIDER · JASA KITA','Terima atau tolak permintaan','Berikan keputusan setelah memeriksa detail pekerjaan.');
?>
<div class="grid">
    <article class="card" data-reveal>
        <div class="card-icon">✦
        </div>
        <h3>Ruang kerja teratur
        </h3>
        <p>Kelola layanan, jadwal, dan permintaan pelanggan.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">⌁
        </div>
        <h3>Kepercayaan pelanggan
        </h3>
        <p>Lengkapi profil dan ikuti proses verifikasi.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">✓
        </div>
        <h3>Transparansi biaya
        </h3>
        <p>Ajukan material dengan rincian yang dapat ditinjau pelanggan.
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