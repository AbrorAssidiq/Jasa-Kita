<?php
require_once __DIR__.'/../../app/layout.php';
page_start('Tentang Jasa Kita','guest','');
section_heading('GUEST · JASA KITA','Menghubungkan kebutuhan dan keahlian','Jasa Kita membantu pelanggan menemukan penyedia jasa dengan proses yang lebih terarah.');
?>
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