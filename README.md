# PBKK-C Pertemuan 10 — MVC ShopEase

| Identitas | Keterangan |
| --- | --- |
| Nama | Antonius Andy Martono |
| NRP | 5025241191 |
| Kelas | PBKK-C |
| Pertemuan | 10 |
| Topik | Model–View–Controller (MVC) |

## Tujuan

Membangun landing page ShopEase berdasarkan PRD studi kasus toko online menggunakan CodeIgniter 4. Tugas ini menerapkan pemisahan routing, controller, model, dan view untuk menampilkan beranda dan mengarahkan pengunjung ke katalog produk.

## Fitur

- **Beranda.** Banner produk pilihan, kolom pencarian, tautan katalog, serta kategori Elektronik, Fashion, dan Aksesoris.
- **Produk terbaru dan terlaris.** Produk terbaru diurutkan berdasarkan tanggal penambahan. Produk terlaris diurutkan berdasarkan jumlah penjualan simulasi (`sales_count`).
- **Katalog dan detail produk.** Pengunjung dapat mencari nama produk, memfilter kategori, mengurutkan harga, dan melihat foto, deskripsi, harga, serta stok.
- **Tentang dan Kontak.** Halaman Tentang menjelaskan toko. Formulir Kontak memvalidasi input dan menampilkan hasil simulasi.

## Teknologi

PHP 8.2+, CodeIgniter 4.7.6, Composer, Bootstrap 5.3.3, Bootstrap Icons, HTML, CSS, dan JavaScript. SQLite digunakan untuk demo lokal. MySQL atau MariaDB dapat dipilih melalui konfigurasi database.

## Arsitektur MVC

| Bagian | File utama | Tanggung jawab |
| --- | --- | --- |
| Routing | [`app/Config/Routes.php`](./app/Config/Routes.php) | Memetakan URL dan metode HTTP ke controller. |
| Controller | [`HomeController.php`](./app/Controllers/HomeController.php), [`ProductController.php`](./app/Controllers/ProductController.php) | Mengambil data beranda, memproses parameter katalog, menampilkan detail, dan memvalidasi formulir kontak. |
| Model | [`CategoryModel.php`](./app/Models/CategoryModel.php), [`ProductModel.php`](./app/Models/ProductModel.php) | Mengambil kategori, menghitung jumlah produk aktif per kategori, dan mengambil produk untuk katalog. |
| View | [`app/Views/frontend/`](./app/Views/frontend/), [`app/Views/layouts/main.php`](./app/Views/layouts/main.php) | Merender halaman publik, navigasi, dan komponen tampilan bersama. |

| Metode | Rute | Handler |
| --- | --- | --- |
| GET | `/` | `HomeController::index` |
| GET | `/catalog` | `ProductController::catalog` |
| GET | `/product/{id}` | `ProductController::detail` |
| GET | `/about` | `HomeController::about` |
| GET | `/contact` | `HomeController::contact` |
| POST | `/contact` | `HomeController::sendContact` |

## Menjalankan aplikasi

1. Siapkan PHP 8.2 atau lebih baru dan Composer 2. Aktifkan ekstensi PHP `intl`, `mbstring`, dan `sqlite3`. Gunakan `php --ini` untuk melihat lokasi `php.ini` yang dipakai CLI.
2. Di folder proyek, instal dependensi dan salin `.env.example` ke `.env` jika file `.env` belum ada. Contoh berikut memakai Command Prompt (CMD).

   ```cmd
   composer install --no-dev
   if not exist .env copy .env.example .env
   php spark migrate
   php spark db:seed CatalogSeeder
   php spark serve --host localhost --port 8080
   ```

3. Buka [http://localhost:8080/](http://localhost:8080/). Seeder membuat tiga kategori dan sembilan produk contoh. SQLite menyimpan data di `writable/shopease.sqlite`.

Untuk MySQL atau MariaDB, aktifkan ekstensi `mysqli`, nyalakan server database, buat database `db_shopease`, lalu isi pengaturan `database.default.*` di `.env` mengikuti `.env.example`. Jalankan migrasi dan seeder dengan perintah yang sama.

## Demo video

[Unduh video demo ShopEase (MP4)](./VIDEO_DEMO/Recording%202026-12-01%20163207.mp4?raw=true)

## Pengujian

- Pemeriksaan sintaks PHP lulus pada 89 file aplikasi.
- Uji HTTP mencakup beranda, pengurutan produk terbaru dan terlaris, pencarian, filter kategori, paginasi, detail produk, halaman Tentang, dan validasi formulir Kontak.
- Migrasi dan pengisian tiga kategori serta sembilan produk berhasil di SQLite dan MariaDB.

## Referensi

- Studi Kasus ShopEase – Online Store, *Product Requirement Document* ShopEase v1.0, dan *Hands-On Lab* ShopEase.
- Salwa Nadia Maharani, referensi tugas [MVC](https://salwanm.blogspot.com/2026/11/mvc.html).
- Proyek dasar [ShopEase di repositori PBKK-C](https://github.com/awokowkw/PBKK-C/tree/main/shopease).
- [Dokumentasi CodeIgniter 4](https://codeigniter4.github.io/userguide/).
