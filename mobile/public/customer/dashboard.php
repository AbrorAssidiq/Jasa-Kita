<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');
page_start('Dashboard','customer','Dashboard');
section_heading('CUSTOMER · JASA KITA','Ringkasan aktivitasmu','Pantau pesanan, pembayaran, dan aktivitas terbaru dalam satu tampilan.');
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