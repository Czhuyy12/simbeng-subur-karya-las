# SIMBENG

### Sistem Informasi Manajemen Proyek dan Rencana Anggaran Biaya Bengkel SUBUR KARYA LAS

## 1. Identitas Proyek

**Mata Kuliah:** Penerapan Teknologi Internet  
**Dosen Pengampu:** Donny Reza, M.Kom

**Judul Tugas:**

Pengembangan Sistem Informasi Manajemen Proyek dan Rencana Anggaran Biaya (RAB) Bengkel SUBUR KARYA LAS Berbasis Web Menggunakan Laravel.

**Anggota Kelompok:**
- Deni Solehudin - 10124069
- Muhammad Ibnu Ali Algifari - 10124047

## 2. Deskripsi Aplikasi

SIMBENG merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan proyek dan Rencana Anggaran Biaya (RAB) pada Bengkel SUBUR KARYA LAS.

Aplikasi ini membantu proses pencatatan data proyek, pengelolaan kategori dan rincian RAB, pemantauan jadwal pekerjaan, serta pengelolaan akun pengguna berdasarkan hak akses.

## 3. Tujuan Pengembangan

- Mempermudah pengelolaan data proyek bengkel.
- Membantu pencatatan kategori dan rincian RAB.
- Memantau jadwal serta progres pekerjaan.
- Menyediakan informasi proyek melalui dashboard.
- Mengatur hak akses pengguna berdasarkan peran.

## 4. Fitur Aplikasi

### Admin

- Login dan logout.
- Melihat dashboard informasi proyek.
- Mengelola data proyek.
- Mengelola kategori RAB.
- Mengelola rincian item RAB.
- Mengelola jadwal dan progres pekerjaan.
- Mengelola akun pengguna.

### Operator

- Login dan logout.
- Melihat dashboard.
- Melihat data proyek.
- Melihat kategori dan rincian RAB.
- Melihat jadwal pekerjaan.
- Memperbarui progres dan status pekerjaan sesuai hak akses.

## 5. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| Laravel | 13.44.1 |
| PHP | 8.5.13 |
| Database | MySQL |
| Frontend | HTML, CSS, JavaScript, Bootstrap |
| Build Tool | Vite |
| Dependency PHP | Composer |
| Dependency JavaScript | NPM |

## 6. Struktur Database

Aplikasi SIMBENG menggunakan lima tabel utama:

| Tabel | Fungsi |
|---|---|
| users | Menyimpan akun pengguna dan hak akses |
| projects | Menyimpan data proyek |
| rab_categories | Menyimpan kategori RAB |
| rab_items | Menyimpan rincian item RAB |
| schedule_items | Menyimpan jadwal dan progres pekerjaan |

Database menggunakan relasi untuk menghubungkan proyek, kategori RAB, rincian anggaran, dan jadwal pekerjaan.

## 7. Persyaratan Sistem

Sebelum menjalankan aplikasi, siapkan:

- PHP yang kompatibel dengan Laravel 13.
- Composer.
- MySQL atau MariaDB.
- Node.js dan NPM.
- Web browser.

## 8. Konfigurasi Environment

File `.env.example` menggunakan konfigurasi bawaan Laravel. Untuk menjalankan SIMBENG, pengguna perlu menyesuaikan konfigurasi environment pada file `.env`.

### 8.1 Membuat File .env

Salin file `.env.example` menjadi `.env` menggunakan perintah:

```powershell
Copy-Item .env.example .env
```

### 8.2 Konfigurasi Aplikasi

Buka file `.env`, kemudian sesuaikan konfigurasi aplikasi menjadi:

```env
APP_NAME="SIMBENG"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=id
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=id_ID
```

Pengaturan bahasa aplikasi disesuaikan dari bahasa Inggris (`en`) menjadi bahasa Indonesia (`id`).

### 8.3 Konfigurasi Database

SIMBENG menggunakan MySQL sebagai database. Sesuaikan konfigurasi berikut pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simbeng_db
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan username dan password dengan konfigurasi MySQL pada komputer masing-masing.

Buat database dengan nama `simbeng_db` melalui phpMyAdmin atau MySQL.

### 8.4 Membuat Application Key

Jalankan perintah berikut melalui terminal:

```bash
php artisan key:generate
```

## 9. Instalasi dan Menjalankan Aplikasi

Ikuti langkah-langkah berikut untuk menjalankan SIMBENG.

### 9.1 Clone Repository

```bash
git clone https://github.com/Czhuyy12/simbeng-subur-karya-las.git
```

Masuk ke direktori proyek:

```bash
cd simbeng-subur-karya-las
```

### 9.2 Install Dependency Laravel

```bash
composer install
```

### 9.3 Install Dependency Frontend

```bash
npm install
```

### 9.4 Konfigurasi Database

Pastikan database `simbeng_db` sudah dibuat dan konfigurasi file `.env` sudah disesuaikan.

### 9.5 Migrasi dan Seeder

Jalankan perintah berikut:

```bash
php artisan migrate --seed
```

Perintah ini digunakan untuk membuat tabel database sekaligus mengisi data awal administrator.

### 9.6 Build Frontend

```bash
npm run build
```

### 9.7 Menjalankan Aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://localhost:8000
```

## 10. Akun Administrator

Akun administrator awal yang tersedia setelah menjalankan seeder:

| Keterangan | Informasi |
|---|---|
| Email | admin@simbeng.test |
| Password | admin12345 |
| Role | Admin |

## 11. Repository GitHub

Source code aplikasi SIMBENG dapat diakses melalui repository berikut:

**GitHub:**  
https://github.com/Czhuyy12/simbeng-subur-karya-las

Repository berisi source code aplikasi, konfigurasi template environment, database migrations, seeder, serta dokumentasi instalasi.

## 12. Catatan

- File `.env` merupakan konfigurasi lokal masing-masing pengguna dan tidak diunggah ke GitHub.
- File `.env.example` tetap menggunakan konfigurasi bawaan Laravel sebagai template.
- Pengguna perlu menyesuaikan konfigurasi database dan bahasa pada file `.env` sebelum menjalankan aplikasi.
- Jangan membagikan `APP_KEY` atau informasi rahasia lainnya.
- Perintah migrasi dan seeder sebaiknya dijalankan pada database baru atau database yang memang disiapkan untuk instalasi aplikasi.
