<?php
require_once __DIR__.'/../../app/layout.php';
require_role('admin');
page_start('Pengaturan komisi','admin','');
section_heading('ADMIN · JASA KITA','Kelola kebijakan komisi','Kebijakan awal 3% selama tiga bulan sejak peluncuran resmi, kemudian 5%.');
?>
<div class="grid">
    <article class="card" data-reveal>
        <div class="card-icon">✦
        </div>
        <h3>Kontrol operasional
        </h3>
        <p>Tinjau aktivitas sesuai kewenangan pengelola.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">⌁
        </div>
        <h3>Keputusan tercatat
        </h3>
        <p>Lakukan pemeriksaan dengan jejak tindak lanjut.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">✓
        </div>
        <h3>Data terstruktur
        </h3>
        <p>Gunakan ringkasan untuk memantau platform.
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