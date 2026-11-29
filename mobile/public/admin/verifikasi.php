<?php
require_once __DIR__.'/../../app/layout.php';
require_role('admin');
page_start('Antrean verifikasi','admin','Verifikasi');
section_heading('ADMIN · JASA KITA','Tinjau pengajuan penyedia','Periksa kelengkapan identitas dan informasi usaha.');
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