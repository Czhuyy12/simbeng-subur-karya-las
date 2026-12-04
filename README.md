# SIMBENG
### Sistem Informasi Manajemen Proyek dan Rencana Anggaran Biaya Bengkel SUBUR KARYA LAS

## 1. Identitas Proyek

**Mata Kuliah:** Penerapan Teknologi Internet  
**Dosen Pengampu:** Donny Reza, M.Kom

**Judul Tugas:**

Pengembangan Sistem Informasi Manajemen Proyek dan Rencana Anggaran Biaya (RAB) Bengkel SUBUR KARYA LAS Berbasis Web Menggunakan Laravel.

**Anggota Kelompok:**
- Deni Solehudin
- Muhammad Ibnu Ali Algifari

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
- MySQL atau MariaDB
