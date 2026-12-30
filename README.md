# Website Desa Manyamba

Aplikasi Laravel 13 berbasis proyek yang dilampirkan, dengan tampilan hijau/krim/emas dan konten awal dari HTML referensi. Data rumah berawalan `CONTOH-` dan foto dari Unsplash adalah ilustrasi, bukan data/foto desa terverifikasi. Periksa kembali sejarah, layanan, kesehatan, dan informasi lain bersama pemerintah desa sebelum diterbitkan. Tidak ada dokumen penting atau akun bawaan.

## Kebutuhan

- PHP **8.3 atau lebih baru** beserta ekstensi Laravel (termasuk PDO SQLite, mbstring, fileinfo dan openssl), Composer, dan SQLite. Persyaratan lengkap tercantum pada `composer.json`.
- Tidak perlu Node/npm untuk tampilan yang disertakan; CSS dan JavaScript sudah tersedia di `public/`.
- Server web harus menunjuk document root ke direktori `public/`, **bukan** akar proyek. File `.env`, basis data, dan folder `storage/` tidak boleh diakses publik.

## Menjalankan lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
# Buat berkas kosong untuk SQLite pada Linux/macOS
mkdir -p database && touch database/database.sqlite
php artisan migrate --seed
php artisan desa:admin
php artisan serve
```

Windows PowerShell: gunakan `New-Item -ItemType File -Force database/database.sqlite` sebagai pengganti `touch`. Buka `http://127.0.0.1:8000`. Masuk melalui `/masuk` menggunakan akun admin yang dibuat secara interaktif. Perintah meminta kata sandi minimal 12 karakter tanpa menampilkan karakter di terminal. Perintah boleh dijalankan lagi untuk membuat admin tambahan; email harus unik. Jangan membagikan akun admin.

## Panduan pengelolaan

- **Informasi umum:** ubah data wilayah, judul/deskripsi bagian, alamat, kontak, dan URL foto hero.
- **Card & foto:** tambah, ubah, hapus, dan atur urutan card untuk profil, pemerintahan, layanan, kesehatan, potensi, dan dokumentasi. Foto unggahan atau URL eksternal dapat digunakan; foto unggahan didahulukan. Hapus foto unggahan dan kosongkan URL untuk menghilangkan foto. Gambar hero bawaan disertakan secara lokal (foto ilustrasi Unsplash); foto lain melalui URL eksternal membutuhkan internet dan ketersediaan penyedia.
- **Data rumah:** kelola nomor rumah, nama kepala keluarga, dan jabatan. Pencarian publik dan halaman 10 data disediakan. **Tabel ini publik**; jangan gunakan data pribadi riil tanpa dasar hukum, izin/otorisasi dan penilaian privasi yang sesuai. Ganti semua data contoh.
- **Dokumen:** unggah PDF, DOC/DOCX, XLS/XLSX, atau ZIP maks. 20 MB dan tetapkan kunci minimal 8 karakter. Berkas disimpan pada `storage/app/private`, tidak dalam folder publik; judul dan deskripsi dokumen dapat dilihat publik. Jangan menaruh informasi rahasia di judul/deskripsi. Hanya admin dan akun dusun yang sudah masuk dapat mencoba mengunduh, dan masing-masing harus memasukkan kunci yang benar. Bagikan kunci lewat saluran lain yang aman. Kunci adalah kontrol akses aplikasi, bukan enkripsi berkas. Dokumen yang sudah diunduh dapat disalin atau dibagikan oleh penerima.
- **Akun dusun:** admin membuat, mengubah kata sandi, atau menghapus akun. Akun dusun hanya bisa melihat dan mengunduh dokumen dengan kunci; tidak dapat mengubah konten. Berikan kata sandi awal secara aman. Akun dihapus jika hak akses tidak lagi diperlukan.
- Admin membuka `/admin`; akun dusun diarahkan ke `/dokumen`. Login dan percobaan unduh dibatasi 5 kali per menit per alamat IP. Hindari reverse proxy tanpa konfigurasi IP yang benar.

## Sebelum produksi

Gunakan HTTPS, atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` ke alamat HTTPS, dan `SESSION_SECURE_COOKIE=true` di `.env`. Lindungi izin berkas dan backup database serta `storage/app/private` secara terpisah dan aman. Setel hak tulis hanya untuk `storage` dan `bootstrap/cache`; batasi ukuran upload pada PHP/server setidaknya 20 MB. Hindari menyimpan rahasia di repositori. Tinjau aturan akses dan kebijakan privasi, lakukan uji keamanan, dan verifikasi backup serta pemulihan sebelum memuat data riil. Tidak ada alur reset mandiri; admin harus mengganti kata sandi akun dusun. Daftar dokumen dan tabel rumah bersifat publik. Penyimpanan dan pengguna server tetap memiliki akses terhadap berkas privat; gunakan kontrol infrastruktur tambahan sesuai kebutuhan.

## Pengujian

Jalankan `php artisan test` setelah dependensi dipasang. Tes contoh mencakup paginasi/pencarian rumah, pembatasan admin/dusun, dan unduh dengan kunci. Periksa tampilan dan operasi unggah/unduh pada server tujuan serta berbagai perangkat sebelum diterbitkan.
