# Jakarta Wisata – Sistem Informasi Wisata Jakarta (V1.0)

Aplikasi web informasi pariwisata Daerah Khusus Ibukota (DKI) Jakarta berbasis **Laravel 10**, **MySQL**, **Blade Template**, dan **Tailwind CSS**.

---

## 📌 Deskripsi Proyek
Jakarta Wisata adalah sistem informasi pariwisata terpadu yang menyajikan direktori destinasi wisata ibu kota (sejarah, edukasi, alam, rekreasi, keluarga) beserta tarif tiket resmi dan jam operasional. Dilengkapi dengan portal publik yang responsif dan panel dashboard admin lengkap untuk pengelolaan data kategori, destinasi, dan tarif tiket.

---

## 🛠️ Tech Stack
- **Framework:** Laravel 10
- **Bahasa:** PHP 8.1+
- **Database:** MySQL
- **Autentikasi:** Laravel Breeze (Blade)
- **Frontend CSS:** Tailwind CSS (CDN)
- **Icons:** Lucide Icons (CDN)
- **Font:** Plus Jakarta Sans (Google Fonts)

---

## 🚀 Fitur Utama (V1.0)

### 1. Website Publik (Guest & User)
- **Beranda (`/`):** Hero section asimetris pariwisata Jakarta, micro stats, kategori dinamis, rekomendasi tempat wisata unggulan, keunggulan layanan, dan footer informatif.
- **Daftar Wisata (`/wisata`):** Katalog objek wisata aktif, pencarian instan nama & lokasi, filter pills kategori, dan paginasi rapi dengan penanganan *empty state*.
- **Detail Wisata (`/wisata/{slug}`):** Foto resolusi tinggi, nama, kategori, alamat, jam operasional, ulasan deskripsi lengkap, rincian harga tiket dewasa & anak-anak, serta rekomendasi wisata serupa.
- **Autentikasi Breeze:** Login dan registrasi pembeli terintegrasi dengan penugasan otomatis role `user` dan input nomor telepon.

### 2. Dashboard & Panel Admin (`/admin`)
- **Dashboard (`/admin/dashboard`):** 4 Kartu statistik dinamis (Total Kategori, Total Destinasi, Wisata Aktif, Jenis Tiket), akses cepat, dan tabel destinasi terbaru.
- **CRUD Kategori Wisata (`/admin/categories`):** Tambah, edit, cari, dan hapus kategori dengan pembuatan auto slug unik serta pencegahan penghapusan jika kategori masih digunakan destinasi.
- **CRUD Tempat Wisata (`/admin/destinations`):** Pengelolaan objek wisata lengkap, upload gambar (JPG, JPEG, PNG, WEBP max 2MB) dengan preview, status aktif/nonaktif, pencarian dan filter kategori & status.
- **CRUD Data Tiket (`/admin/tickets`):** Pengaturan tarif harga, kuota harian, status ketersediaan tiket dewasa dan anak-anak per destinasi dengan pencegahan jenis tiket duplikat.
- **Keamanan & Middleware:** Seluruh route admin dilindungi middleware `['auth', 'admin']`. Pengguna tanpa hak akses ditolak dengan respon HTTP `403 Forbidden`.

---

## ⚙️ Panduan Menjalankan Proyek Secara Lokal

### 1. Prasyarat Sistem
- PHP 8.1 atau lebih baru (dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`).
- MySQL / MariaDB (via Laragon atau XAMPP).
- Composer.

### 2. Konfigurasi Database (`.env`)
Pastikan file `.env` di dalam folder `jakarta-wisata` telah terkonfigurasi:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jakarta_wisata
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Jalankan Migrasi & Data Seeder
```powershell
php artisan migrate:fresh --seed
```

### 4. Buat Symbolic Link Storage (untuk Upload Gambar)
```powershell
php artisan storage:link
```

### 5. Jalankan Server Development
```powershell
php artisan serve
```
Buka browser pada: `http://localhost:8000`

---

## 🔐 Kredensial Default Administrator
- **URL Login:** `http://localhost:8000/login`
- **Email:** `admin@jakartawisata.com`
- **Password:** `Admin@12345`

*Setelah login, akun admin akan secara otomatis diarahkan ke `/admin/dashboard`.*

---

## 🧪 Pengujian Otomatis
Jalankan rangkaian test otomatis:
```powershell
php artisan test
```
Seluruh 50 unit & feature test (184 assertions) lulus 100%.

---
&copy; 2026 Jakarta Wisata – Tim Pengembang Sistem Informasi.
