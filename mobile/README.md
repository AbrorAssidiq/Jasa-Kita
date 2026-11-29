# Jasa Kita — Web starter (85 halaman)

## Menjalankan di laptop
1. Ekstrak ZIP ini ke folder kerja, misalnya `C:\xampp\htdocs\Jasa-Kita`.
2. Buka folder tersebut di VS Code.
3. Jalankan XAMPP dan aktifkan MySQL.
4. Buka phpMyAdmin (`http://localhost/phpmyadmin`) lalu import `database/schema.sql`.
5. Jalankan server dari folder proyek:
   ```powershell
   C:\xampp\php\php.exe -S localhost:8000
   ```
6. Buka `http://localhost:8000`.

## Akun
Daftar akun melalui halaman Daftar. Akun baru dibuat sebagai Customer. Peran Provider dan Admin tidak dapat dipilih melalui pendaftaran publik.

Pengunjung dapat memilih **Lanjutkan sebagai Pengunjung** pada halaman Masuk untuk membuka halaman publik tanpa akun. Akses ke halaman khusus Customer, Provider, dan Admin tetap memerlukan sesi akun dengan peran yang sesuai.

## Catatan penting
Paket ini adalah fondasi UI dan routing 88 halaman, bukan sistem produksi yang seluruh alur bisnisnya telah selesai. Login dan registrasi terhubung ke tabel users. Halaman lainnya menyediakan struktur tampilan awal dan belum menyimpan seluruh aksi bisnis. Pembayaran gateway, OTP SMS/WhatsApp, chat real-time, refund, payout/split settlement, upload dokumen, dan notifikasi membutuhkan implementasi backend serta kredensial penyedia layanan. Admin harus dibuat secara aman melalui proses provisioning terpisah, bukan pendaftaran publik.

Komisi bisnis yang ditampilkan sebagai kebijakan: 3% selama tiga bulan pertama sejak peluncuran resmi, kemudian 5%. Tidak ada fitur dompet internal pada fase awal. Pembayaran material terpisah dari pembayaran jasa dan setiap perubahan harga harus memperoleh persetujuan baru pelanggan.
