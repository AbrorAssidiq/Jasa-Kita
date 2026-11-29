<?php
require_once __DIR__.'/../../app/layout.php';
require_role('provider');
page_start('Ringkasan pendapatan','provider','Pendapatan');
section_heading('PROVIDER · JASA KITA','Pantau hasil pekerjaan','Lihat nilai jasa, komisi platform, dan estimasi pendapatan bersih.');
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
<div class="stats" data-reveal>
    <div class="stat"><span>Total aktivitas</span><strong>—</strong>
    </div>
    <div class="stat"><span>Menunggu tindakan</span><strong>—</strong>
    </div>
    <div class="stat"><span>Selesai</span><strong>—</strong>
    </div>
    <div class="stat"><span>Perlu ditinjau</span><strong>—</strong>
    </div>
</div>
<div class="panel" data-reveal>
    <h3>Aktivitas terbaru
    </h3>
    <p style="color:#718096;font-size:12px">Data akan tampil setelah aktivitas tersimpan di database.
    </p>
    <div class="empty-state"><strong>Belum ada data untuk ditampilkan</strong>Mulai gunakan fitur ini untuk membangun riwayat aktivitas.
    </div>
</div>
<?php
page_end();
?>