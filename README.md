# Praktikum Teknologi Komunikasi Data

Aplikasi web PHP sederhana untuk praktikum client-server: form mahasiswa,
pengelolaan data mahasiswa (CRUD), dan monitoring suhu/kelembapan.

Database memakai **PostgreSQL** dan sudah disiapkan untuk **Supabase**, sehingga
aplikasi bisa di-deploy ke Vercel dengan data yang tersimpan permanen.

## Struktur folder

```
.
├── api/
│   └── index.php              # Entry point: router + penyaji aset saat dev lokal
├── app/
│   ├── bootstrap.php          # Konstanta, pemuat .env, timezone
│   ├── helpers.php            # e(), url(), redirect(), abort()
│   ├── database.php           # Koneksi PostgreSQL (PDO) dari environment
│   ├── routes.php             # Daftar route aplikasi
│   ├── layout/
│   │   ├── header.php         # <head>, topbar, pembuka <main>
│   │   └── footer.php
│   └── pages/                 # Halaman per fitur
│       ├── home.php
│       ├── form.php
│       ├── proses.php
│       ├── info.php
│       ├── error.php
│       ├── mahasiswa/
│       │   ├── index.php
│       │   ├── tambah.php
│       │   ├── edit.php
│       │   ├── simpan.php
│       │   ├── update.php
│       │   └── hapus.php
│       └── monitoring/
│           ├── index.php
│           └── simpan.php
├── database/
│   └── schema.sql             # Skema tabel PostgreSQL / Supabase
├── public/
│   └── style.css              # Aset statis (disajikan di root URL)
├── .env.example
├── vercel.json
└── README.md
```

## Route

| Method | Path                  | Keterangan                    |
|--------|-----------------------|-------------------------------|
| GET    | `/`                   | Beranda praktikum             |
| GET    | `/form`               | Form input mahasiswa          |
| POST   | `/proses`             | Menampilkan data yang dikirim |
| GET    | `/info`               | Waktu server                  |
| GET    | `/mahasiswa`          | Daftar mahasiswa              |
| GET    | `/mahasiswa/tambah`   | Form tambah mahasiswa         |
| POST   | `/mahasiswa/simpan`   | Simpan mahasiswa              |
| GET    | `/mahasiswa/edit?id=` | Form edit mahasiswa           |
| POST   | `/mahasiswa/update`   | Perbarui mahasiswa            |
| POST   | `/mahasiswa/hapus`    | Hapus mahasiswa               |
| GET    | `/monitoring`         | Data + form monitoring        |
| POST   | `/monitoring/simpan`  | Simpan data sensor            |

## 1. Siapkan Supabase

1. Buat akun dan project baru di <https://supabase.com>.
2. Buka **SQL Editor**, tempel isi `database/schema.sql`, lalu klik **Run**.
   Tabel `mahasiswa` dan `monitoring` akan dibuat di schema `public`.
3. Buka **Project Settings -> Database -> Connection string**.
4. Pilih **Session pooler** (port **5432**), lalu salin URI-nya. Bentuknya:

   ```
   postgresql://postgres.<project-ref>:<password>@aws-0-<region>.pooler.supabase.com:5432/postgres
   ```

   Gunakan session pooler karena aplikasi memakai prepared statement PDO.
   Transaction pooler (port 6543) tidak mendukung prepared statement secara penuh.

> Password yang mengandung karakter khusus harus di-URL-encode
> (contoh `@` menjadi `%40`).

## 2. Jalankan lokal

Prasyarat: PHP 8.1+ dengan ekstensi `pdo_pgsql` (cek `php -m | grep pgsql`).

> Ingin PostgreSQL lokal? Buat database lalu jalankan
> `psql -d postgres -f database/schema.sql` dan isi `DB_*` di `.env`.

1. Salin konfigurasi lalu isi `DATABASE_URL` milik Supabase:

   ```bash
   cp .env.example .env
   ```

   ```dotenv
   APP_DEBUG=1
   APP_TIMEZONE=Asia/Jakarta
   DATABASE_URL=postgresql://postgres.xxxx:password@aws-0-xxxx.pooler.supabase.com:5432/postgres
   ```

2. Jalankan server:

   ```bash
   php -S localhost:8000 api/index.php
   ```

3. Buka <http://localhost:8000>. Tambah satu mahasiswa untuk memastikan data
   benar-benar masuk ke Supabase (cek juga di **Table Editor**).

## 3. Deploy ke Vercel

Vercel tidak menjalankan PHP secara native. Proyek ini memakai runtime komunitas
[`vercel-php`](https://github.com/vercel-community/php) dan database Supabase
yang diakses lewat jaringan.

1. Import repositori ini ke Vercel.
2. Tambahkan Environment Variables di **Project Settings -> Environment Variables**:

   | Name            | Value                                              |
   |-----------------|----------------------------------------------------|
   | `DATABASE_URL`  | connection string Session pooler Supabase          |
   | `APP_DEBUG`     | `0`                                                |
   | `APP_TIMEZONE`  | `Asia/Jakarta`                                     |

   Bisa juga memakai variabel terpisah: `DB_HOST`, `DB_PORT`, `DB_DATABASE`,
   `DB_USER`, `DB_PASSWORD`, `DB_SSLMODE=require`.
3. Deploy, lalu buka URL produksi dan uji tambah/edit/hapus mahasiswa.

Catatan:

- Folder `public/` disajikan sebagai aset statis di root, sedangkan seluruh
  request lain diarahkan ke `api/index.php` melalui `rewrites` di `vercel.json`.
- `vercel-php` adalah runtime komunitas dan sudah diarsipkan oleh pembuatnya.
  Selama paket masih tersedia, deployment tetap berjalan. Untuk jangka panjang,
  pertimbangkan hosting PHP biasa (VPS/shared hosting) atau container.
- Setiap request serverless membuka koneksi database baru. Session pooler
  Supabase membatasi jumlah koneksi; untuk trafik besar gunakan transaction
  pooler disertai penyesuaian prepared statement.
- Project Supabase gratis akan pause setelah lama tidak dipakai; request pertama
  setelah pause bisa lambat.

## Keamanan

- Kredensial database hanya dibaca dari environment, tidak disimpan di kode.
- Aplikasi memakai koneksi Postgres server-side, **bukan** anon key Supabase.
  Jangan pernah menaruh `service_role` key atau password database di frontend.
- RLS diaktifkan dan tanpa policy publik, sehingga tabel tidak bisa dibaca lewat
  REST API anonim. Koneksi `postgres` dari server tetap bisa mengaksesnya.
- Aksi hapus memakai POST, bukan link GET.
- Validasi dilakukan di server dan output di-escape dengan `htmlspecialchars`.
- Belum ada autentikasi/otorisasi maupun CSRF token; aplikasi ini untuk latihan,
  bukan sistem produksi publik.
