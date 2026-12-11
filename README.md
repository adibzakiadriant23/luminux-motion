# Luminix Motion — Laravel Website

Website profil bisnis untuk jasa fotografi, videografi/dokumentasi, dan produksi film pendek.

## Fitur
- Landing page responsif dengan gaya modern minimalis.
- Bagian layanan, portofolio, tentang studio, dan kontak.
- Formulir permintaan proyek dengan validasi Laravel.
- Pesan dari formulir disimpan ke tabel `contact_messages`.
- Navigasi mobile.

## Cara memasang

1. Buat proyek Laravel baru (disarankan Laravel 11/12/13):
   ```bash
   composer create-project laravel/laravel luminix-motion
   ```
2. Ekstrak paket ini, lalu salin folder dan file di dalamnya ke folder proyek Laravel. Izinkan file yang ada untuk diganti, khususnya `routes/web.php`.
3. Atur database di file `.env`, contoh MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=luminix _studio
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Buat database `luminix _studio` melalui phpMyAdmin atau MySQL.
5. Jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```
6. Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

## Lokasi file utama
- `routes/web.php` — rute halaman utama dan formulir.
- `app/Http/Controllers/ContactController.php` — validasi dan penyimpanan pesan.
- `app/Models/ContactMessage.php` — model pesan.
- `database/migrations/...create_contact_messages_table.php` — tabel database.
- `resources/views/home.blade.php` — isi halaman.
- `resources/views/layouts/app.blade.php` — layout utama.
- `public/css/style.css` — desain dan responsivitas.
- `public/js/app.js` — interaksi menu mobile.

## Sebelum dipublikasikan
- Ganti email `hello@luminixmotion.id` dan Instagram `@luminixmotion` dengan kontak resmi.
- Ganti foto ilustrasi pada halaman portofolio dengan hasil karya milik studio.
- Tambahkan nomor WhatsApp resmi bila ingin tombol chat langsung.
- Aktifkan HTTPS dan siapkan konfigurasi email/backup database untuk produksi.

Catatan: paket ini berisi file aplikasi untuk ditempelkan ke proyek Laravel, bukan instalasi Laravel lengkap dan bukan folder `vendor`.


# Luminux Motion

Website Jasa Dokumentasi dan Produksi Film Pendek.

## Identitas Kelompok

**Nama Kelompok: Luminux Team**

### Anggota Kelompok

1. Adib Zaky Adriant
2. Muhammad Zidan
3. Ilham Fariza

## Deskripsi Proyek

Luminux Motion merupakan website jasa dokumentasi yang menyediakan layanan fotografi, videografi, dokumentasi acara, dan produksi film pendek.

