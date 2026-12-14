# Jasa Kita — Web starter (85 halaman)

## Menjalankan di laptop
1. Ekstrak ZIP ini ke folder kerja, misalnya `C:\xampp\htdocs\Jasa-Kita`.
2. Buka folder tersebut di VS Code.
3. Jalankan XAMPP dan aktifkan MySQL.
4. Buka phpMyAdmin (`http://localhost/phpmyadmin`) lalu import `database/schema.sql`.
5. Jalankan server dari folder proyek:
   ```powershell
   $env:APP_BASE_URL = 'http://localhost:8000'
   $env:MAIL_FROM = 'noreply@domain-anda.com'
   C:\xampp\php\php.exe -S localhost:8000
   ```
6. Buka `http://localhost:8000`.

## Portal Admin terpisah
Portal Admin lokal berjalan pada alamat dan sesi yang berbeda dari website Pelanggan/Provider:
1. Pastikan MySQL XAMPP aktif dan website utama tetap berjalan di port `8000`.
2. Jalankan `start-admin.bat` dari folder proyek. Jendela terminal harus tetap terbuka selama portal digunakan.
3. Buka `http://localhost:8001/`; alamat ini akan mengarahkan ke login Admin.

Portal Admin menggunakan kode dan database MySQL yang sama, tetapi sesi login terpisah. Router Admin hanya membuka halaman Admin, login/pemulihan akun, serta aset yang diperlukan; halaman Pengunjung, Pelanggan, dan Provider tidak tersedia dari port Admin.
Halaman Data Pesanan membaca pesanan dari tabel `orders`; catatan tindak lanjut Admin disimpan pada tabel `admin_order_notes` yang dibuat oleh `database/schema.sql`.

## Pemulihan kata sandi
Halaman **Lupa kata sandi?** mengirim tautan reset satu kali yang berlaku selama satu jam. Setelah memperbarui proyek, import ulang `database/schema.sql` di phpMyAdmin agar tabel `password_resets`, kolom profil usaha, dan 10 kategori layanan tersedia; perubahan skema menggunakan perintah yang aman dijalankan kembali.

Atur `APP_BASE_URL` ke alamat aplikasi dan `MAIL_FROM` ke alamat pengirim yang valid sebelum menjalankan server. PHP juga harus dikonfigurasi untuk mengirim email melalui SMTP (di XAMPP, atur `php.ini`/Sendmail sesuai penyedia email). Untuk server publik, gunakan URL HTTPS. Jangan menyimpan kata sandi SMTP di repository. File `.env.example` hanya contoh; aplikasi membaca variabel lingkungan proses dan tidak memuat file `.env` secara otomatis.

## Foto profil Provider
Provider dapat menyimpan satu foto profil/cover berformat JPG, PNG, atau WebP dengan ukuran maksimal 2 MB. Pastikan PHP dapat menulis ke `assets/uploads/providers`; folder ini menyimpan gambar yang sudah divalidasi dan menolak akses ke berkas skrip.

## Akun
Daftar akun melalui halaman Daftar. Akun baru dibuat sebagai Customer. Peran Provider dan Admin tidak dapat dipilih melalui pendaftaran publik.

Pengunjung dapat memilih **Lanjutkan sebagai Pengunjung** pada halaman Masuk untuk membuka halaman publik tanpa akun. Akses ke halaman khusus Customer, Provider, dan Admin tetap memerlukan sesi akun dengan peran yang sesuai.

## Catatan penting
Paket ini adalah fondasi UI dan routing 88 halaman, bukan sistem produksi yang seluruh alur bisnisnya telah selesai. Login dan registrasi terhubung ke tabel users. Halaman lainnya menyediakan struktur tampilan awal dan belum menyimpan seluruh aksi bisnis. Pembayaran gateway, OTP SMS/WhatsApp, chat real-time, refund, payout/split settlement, upload dokumen, dan notifikasi membutuhkan implementasi backend serta kredensial penyedia layanan. Admin harus dibuat secara aman melalui proses provisioning terpisah, bukan pendaftaran publik.

Komisi bisnis yang ditampilkan sebagai kebijakan: 3% selama tiga bulan pertama sejak peluncuran resmi, kemudian 5%. Tidak ada fitur dompet internal pada fase awal. Pembayaran material terpisah dari pembayaran jasa dan setiap perubahan harga harus memperoleh persetujuan baru pelanggan.
