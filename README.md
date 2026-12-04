# SharpCut POS
 
Aplikasi web kasir (Point of Sale) untuk barbershop, dibuat dengan Laravel sebagai Tugas Pengganti UTS mata kuliah Penerapan Teknologi Internet.
 
## Deskripsi Aplikasi
 
SharpCut POS membantu barbershop mencatat transaksi layanan secara rapi dan tersimpan di database. Tanpa aplikasi, pencatatan manual rawan salah hitung, nomor nota tidak berurutan, dan riwayat sulit dicari. Aplikasi ini menyimpan data layanan, barber, dan pelanggan, menghitung total otomatis, mencatat pembayaran, serta menyimpan riwayat transaksi yang bisa disaring dan dibatalkan oleh admin.
 
## Fitur Utama
 
- **Login (authentication)** dengan dua peran: `admin` dan `kasir`. Pendaftaran akun dinonaktifkan, akun dibuat lewat seeder.
- **Hak akses (middleware role)**: admin mengelola data master dan membatalkan transaksi; kasir hanya melihat data master dan membuat transaksi.
- **CRUD Layanan**: nama, harga, durasi, dengan pencarian dan paginasi.
- **CRUD Barber**: nama, telepon, status aktif/nonaktif.
- **CRUD Pelanggan**: nama dan nomor telepon (unik).
- **Transaksi kasir**: pilih pelanggan, tambah beberapa layanan dengan barber dan jumlah, pembayaran tunai atau QRIS, total dihitung di server, nomor invoice otomatis, dan struk.
- **Riwayat transaksi** dengan pencarian invoice/pelanggan serta filter metode bayar, status, dan tanggal.
- **Pembatalan transaksi** (khusus admin) dengan alasan wajib. Transaksi tidak dihapus agar riwayat tetap utuh.
- **Validasi form** di setiap input dan **proteksi CSRF** di semua form.
 
## Teknologi
 
- PHP 8.3 atau lebih baru
- Laravel 13 (routing, controller, Eloquent ORM, migration, seeder, Blade)
- MySQL
- Bootstrap 5 (dimuat dari CDN, jadi perlu koneksi internet)
- Laravel UI untuk autentikasi
 
## Cara Menjalankan
 
Persyaratan: PHP 8.3+, Composer, dan MySQL (contoh: Laragon).
 
1. Clone repository dan masuk ke foldernya:
```
git clone https://github.com/aditia10124043-hu/barberku.git
cd barberku
```
2. Pasang dependensi:
```
composer install
```
3. Salin file konfigurasi dan buat application key:
```
copy .env.example .env
php artisan key:generate
```
   (di Linux/macOS: `cp .env.example .env`)
4. Buat database kosong bernama `sharpcut_pos` di MySQL (misalnya lewat phpMyAdmin), lalu sesuaikan di `.env`:
```
DB_DATABASE=sharpcut_pos
DB_USERNAME=root
DB_PASSWORD=
```
5. Buat tabel dan isi data contoh:
```
php artisan migrate --seed
```
6. Jalankan aplikasi. Dengan Laragon, buka `http://barberku.test` (nama folder harus `barberku`). Alternatif:
```
php artisan serve
```
   lalu buka `http://127.0.0.1:8000`.
 
### Akun contoh (hasil seeder, hanya untuk pengembangan lokal)
 
| Peran | Email | Password |
|---|---|---|
| Admin | admin@sharpcut.test | password |
| Kasir | kasir@sharpcut.test | password |
 
## Struktur Database
 
Tabel utama: `users`, `services`, `barbers`, `customers`, `transactions`, `transaction_items`. Relasi: satu user mencatat banyak transaksi, satu pelanggan melakukan banyak transaksi, satu transaksi memiliki banyak item, dan setiap item menghubungkan satu layanan dengan satu barber.
 
## Anggota Kelompok
 
| Nama | NIM | Kelas |
|---|---|---|
| [Khairul Indra Styawan] | [10124006] | [IF-1] |
| [Aditia Pramudia] | [10124043] | [IF-1] |