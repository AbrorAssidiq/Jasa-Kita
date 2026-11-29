<?php
require_once __DIR__.'/../../app/layout.php';
require_role('provider');
page_start('Ajukan material','provider','');
section_heading('PROVIDER · JASA KITA','Rincikan kebutuhan material','Masukkan spesifikasi, jumlah, satuan, dan harga secara transparan.');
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