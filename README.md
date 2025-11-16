# Kucing — Aplikasi Adopsi Kucing (PHP + MySQL)

Deskripsi singkat: aplikasi web lama berbasis PHP dan MySQL untuk manajemen dan adopsi kucing. Proyek ini dirancang untuk dijalankan pada lingkungan XAMPP (Windows) atau server LAMP serupa.

## Fitur
- Halaman publik untuk melihat daftar kucing dan detail (`home.php`, `adopt.php`, `detail_kucing.php`).
- Autentikasi akun dan profil pengguna (`daftar.php`, `akun.php`, `aksi_profil.php`).
- Panel owner/admin untuk menambah, mengubah, menghapus, dan menandai kucing sebagai teradopsi.
- Sistem pesan/laporan (controller `aksi_kirim_pesan.php`, `aksi_report.php`).

## Prasyarat
- PHP 7.x atau lebih baru
- MySQL (dapat dipasang lewat XAMPP)
- Web server (Apache via XAMPP direkomendasikan)
- Browser modern

## Persiapan cepat (Windows + XAMPP)
1. Pastikan XAMPP terpasang dan jalankan `Apache` dan `MySQL` melalui XAMPP Control Panel.
2. Salin proyek ke folder `htdocs`. Di mesin Anda sepertinya sudah berada di `D:\xampp\htdocs\kucing`.
3. Buat database baru (mis. `kucing_db`) lalu import file SQL:

   - Menggunakan phpMyAdmin: buka `http://localhost/phpmyadmin`, buat database baru lalu klik `Import` -> pilih `config/db/adopcing.sql`.

   - Menggunakan command line (PowerShell):

```powershell
# Jika mysql tersedia di PATH
mysql -u root -p kucing_db < "D:\xampp\htdocs\kucing\config\db\adopcing.sql"

# Jika tidak, gunakan path lengkap (contoh):
"C:\\xampp\\mysql\\bin\\mysql.exe" -u root -p kucing_db < "D:\\xampp\\htdocs\\kucing\\config\\db\\adopcing.sql"
```

4. Konfigurasi koneksi database: edit file `config/koneksi.php` dan sesuaikan host, username, password, dan nama database. Contoh konfigurasi:

```php
<?php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'kucing_db';

$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
?>
```

5. Periksa folder upload/gambar agar dapat ditulis oleh web server: `foto/profil`, `foto/rumah`, `img`.

6. Buka aplikasi di browser: `http://localhost/kucing/` (atau `http://localhost:<port>/kucing` jika Apache berjalan di port berbeda).

## Struktur proyek (ringkasan)
- `index.php` — pintu masuk aplikasi
- `model.php` — fungsi model/database umum
- `controller/` — aksi dan endpoints pemrosesan form
- `config/koneksi.php` — konfigurasi database
- `config/db/adopcing.sql` — dump SQL untuk membuat skema + data contoh
- `view/` — file view (halaman HTML/PHP)
- `foto/`, `img/` — folder media (profil, gambar kucing, dsb)
- `plugins/` — aset pihak ketiga (JS/CSS)

## Penyesuaian yang mungkin perlu
- Jika aplikasi menggunakan kredensial admin default pada DB dump, ubah password lewat phpMyAdmin.
- Jika ada perubahan path atau virtual host, perbarui konfigurasi URL di kode (jika ada hard-coded path).

## Cara kontribusi
- Fork repository ini.
- Buat branch baru: `git checkout -b fix/feature-atau-bug`.
- Commit perubahan dan push ke fork Anda.
- Buat pull request dengan deskripsi perubahan dan alasan.

## Lisensi
Tambahkan file `LICENSE` sesuai pilihan Anda. Jika tidak yakin, gunakan `MIT` sebagai default.

## Kontak
Jika ingin saya bantu menyesuaikan README (mis. menambahkan kredensial default, badge, screenshot, atau instruksi deploy), beri tahu detail apa yang ingin ditambahkan.

## Kredit
**Dikembangkan oleh:** Khairul Adha  
**Email:** r4dioz.88@gmail.com  
**Website:** [www.rainbowcodec.com](http://www.rainbowcodec.com)

---
Catatan: README ini dibuat berdasarkan struktur file di proyek. Jika ada konfigurasi khusus lain (mis. environment variables, cron jobs, atau layanan pihak ketiga), tambahkan informasi tersebut agar pengguna lain mudah menjalankan aplikasi.
