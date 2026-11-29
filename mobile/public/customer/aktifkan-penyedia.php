<?php
require_once __DIR__.'/../../app/layout.php';
require_role('customer');
page_start('Aktifkan peran penyedia','customer','');
section_heading('CUSTOMER · JASA KITA','Kembangkan akun menjadi penyedia','Gunakan akun yang sama untuk mengajukan peran penyedia jasa.');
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
    <h3>Informasi pengajuan
    </h3>
    <div class="field"><label>Nama / judul</label><input placeholder="Masukkan informasi">
    </div>
    <div class="field"><label>Deskripsi atau catatan</label><textarea rows="4" placeholder="Jelaskan kebutuhan secara rinci"></textarea>
    </div>
    <button class="btn btn-primary" data-click-feedback type="button">Simpan sebagai draf
    </button>
    <div class="notice">Form ini merupakan tampilan awal. Penyimpanan dan alur persetujuan perlu dihubungkan pada tahap implementasi backend.
    </div>
</div>
<?php
page_end();
?>