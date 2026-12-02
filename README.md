# Website Portofolio & Blog Pribadi (AFL-2)

Website portofolio dan blog pribadi dinamis yang dibangun menggunakan framework **Laravel** dengan arsitektur **MVC (Model-View-Controller)**, **Eloquent ORM**, **MySQL**, **Blade Templating Engine**, dan **Bootstrap 5**. Proyek ini merupakan pengembangan lanjutan dari AFL-1 untuk memenuhi tugas Assessment for Learning 2 (AFL-2).

**Identitas Mahasiswa:**
- **Nama:** Frederich Irawan
- **NIM:** 1076012514001

---

## Fitur & Halaman Utama

### Halaman Publik
- **Home (`/`):** Halaman beranda berisi profil singkat, 3 portofolio terbaru, dan 2 artikel blog terbaru yang diambil secara dinamis dari database.
- **About (`/about`):** Informasi mengenai latar belakang, keahlian teknis, dan pengalaman.
- **Portfolio (`/portfolio`):** Daftar karya/proyek menggunakan *reusable* Blade Component (`<x-portfolio_card />`), dilengkapi fitur pencarian (*search*), pengurutan (*sort*), dan paginasi Bootstrap 5.
- **Blog (`/blog`):** Daftar artikel dengan gambar sampul, badge kategori, tanggal publikasi, ringkasan, serta fitur pencarian, pengurutan, dan paginasi.
- **Detail Blog (`/blog/{slug}`):** Halaman dinamis yang menampilkan isi lengkap artikel berdasarkan `slug`, dilengkapi daftar komentar dan formulir untuk menambahkan komentar baru secara langsung ke database.
- **Contact (`/contact`):** Halaman informasi dan formulir kontak.

### Halaman Manajemen Data (CRUD)
- **Kelola Portofolio (`/manage/portfolios`):** Fitur Create, Read, Update, dan Delete (CRUD) data portofolio, pemilihan relasi multi-teknologi (*checkbox*), serta unggah gambar proyek (maksimal 5 MB).
- **Kelola Blog (`/manage/blogs`):** Fitur CRUD artikel blog, pemilihan kategori artikel, serta unggah gambar sampul (maksimal 5 MB).

---

## Struktur Database (6 Tabel Berelasi)

Aplikasi menggunakan database MySQL (`webdev_afl2`) dengan struktur relasi berikut:
1. **`portfolios`** — Menyimpan data proyek portofolio (`title`, `slug`, `description`, `image`, `published_at`).
2. **`technologies`** — Menyimpan daftar teknologi/keahlian (`name`).
3. **`portfolio_technologies`** — Tabel *pivot* untuk relasi *Many-to-Many* antara `portfolios` dan `technologies`.
4. **`categories`** — Menyimpan kategori artikel blog (`name`, `slug`).
5. **`blogs`** — Menyimpan artikel blog yang berelasi *One-to-Many* dengan `categories`.
6. **`blog_comments`** — Menyimpan komentar pengunjung yang berelasi *One-to-Many* dengan `blogs`.

---

## Teknologi yang Digunakan

- **Backend:** PHP & Laravel Framework (Eloquent ORM, Factory & Seeder)
- **Database:** MySQL
- **Frontend:** Laravel Blade, HTML5, CSS3, Bootstrap 5
- **Local Development:** Laravel Herd

---

## Cara Menjalankan Aplikasi

1. **Clone repository ini:**
   ```bash
   git clone [https://github.com/erichyuhu/Web-Develop-Laravel.git](https://github.com/erichyuhu/Web-Develop-Laravel.git)
   cd NAMA_REPO
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env`:**
   ```bash
   cp .env.example .env
   ```

   cek koneksi database
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=webdev_afl2
   DB_USERNAME=root
   DB_PASSWORD=

4. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```
5. **Jalankan migrasi tabel dan seeder:**
   php artisan migrate --seed

6. **Simbolic Link untuk penyimpanan gambar:**
   php artisan storage:link

7. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka browser dan akses `http://127.0.0.1:8000` (atau akses langsung melalui domain lokal jika menggunakan Laravel Herd).

---

## Penggunaan AI

Dalam pengerjaan proyek ini, AI digunakan sebagai alat bantu (*coding assistant*) untuk:
- Membantu perancangan skema migrasi relasi tabel, Model Factory, dan Database Seeder pada Laravel.
- Membantu debugging dan pemecahan error terkait integrasi Eloquent ORM, validasi form CRUD, serta konfigurasi penyimpanan file (storage:link dan pemanggilan aset gambar).
- Memberikan referensi penggunaan komponen Bootstrap 5 untuk tata letak responsif, tabel manajemen data, dan tampilan paginasi.

Seluruh integrasi kode, penyesuaian konten, aset gambar, serta pengujian akhir dilakukan dan diverifikasi secara mandiri.