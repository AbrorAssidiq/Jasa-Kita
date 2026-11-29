<?php
require_once __DIR__.'/../../app/layout.php';
page_start('Beranda','guest','Beranda');
section_heading('GUEST · JASA KITA','Temukan tenaga ahli yang tepat','Jelajahi layanan pilihan untuk kebutuhan rumah, bisnis, dan aktivitas harian.');
?>
<section class="hero" data-reveal>
    <div class="hero-content"><span class="eyebrow">MARKETPLACE JASA TERPILIH</span>
        <h1>Keahlian tepat,<br>pekerjaan lebih tenang.
        </h1>
        <p>Temukan penyedia jasa untuk kebutuhan sehari-hari. Bandingkan layanan, pahami detail pekerjaan, lalu pesan dengan alur yang jelas.
        </p><a class="btn" href="/public/guest/kategori.php">Jelajahi layanan →</a>
    </div>
</section>
<div style="height:38px">
</div>
<div class="grid">
    <article class="card" data-reveal>
        <div class="card-icon">✦
        </div>
        <h3>Pilihan terkurasi
        </h3>
        <p>Temukan layanan yang sesuai dengan kebutuhanmu.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">⌁
        </div>
        <h3>Profil transparan
        </h3>
        <p>Kenali informasi penyedia sebelum mengambil keputusan.
        </p><a class="card-link" href="#">Pelajari lebih lanjut →</a>
    </article>
    <article class="card" data-reveal>
        <div class="card-icon">✓
        </div>
        <h3>Proses terarah
        </h3>
        <p>Ikuti alur pemesanan dengan status yang jelas.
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