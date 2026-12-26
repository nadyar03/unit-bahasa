# PRODUCT REQUIREMENTS DOCUMENT (PRD)
# PORTAL UNIT BAHASA

## 1. Identitas Proyek

- Nama Proyek: Portal Website Unit Bahasa
- Jenis Proyek: Website Portal Institusi
- Nomor Project: 27
- Institusi: Unit Bahasa
- Mata Kuliah: WEB
- Program Studi: Teknik Informatika
- Semester: III

## 2. Latar Belakang

Unit Bahasa merupakan unit yang menyediakan layanan pengujian dan pengembangan kemampuan bahasa. Informasi mengenai jadwal tes dan biaya tes perlu disampaikan melalui sebuah website agar mudah diakses oleh mahasiswa maupun masyarakat umum.

Portal Unit Bahasa dikembangkan sebagai media informasi yang menyediakan profil unit, layanan tes bahasa, jadwal pelaksanaan tes, informasi tarif, berita, dan pengumuman. Website juga dilengkapi halaman admin untuk memudahkan pengelolaan informasi.

## 3. Tujuan Website

1. Menyediakan informasi profil Unit Bahasa.
2. Memudahkan pengunjung melihat jadwal tes bahasa.
3. Menyediakan informasi tarif setiap jenis tes.
4. Mempermudah admin mengelola konten website.
5. Menyediakan portal informasi yang responsif dan mudah digunakan.

## 4. Teknologi yang Digunakan

- Laravel 13
- PHP 8.3 atau lebih baru
- Blade Template
- Tailwind CSS
- Alpine.js
- MySQL untuk database lokal
- PostgreSQL melalui Supabase untuk database online
- Supabase Storage untuk penyimpanan gambar
- Google Stitch untuk desain UI
- Antigravity IDE
- OpenCode
- Vercel untuk deployment

## 5. Fitur Halaman Publik

### 5.1 Beranda
Menampilkan hero section, identitas Unit Bahasa, informasi singkat, dan navigasi website.

### 5.2 Profil Unit Bahasa
Menampilkan informasi tentang unit, sambutan, visi, dan misi.

### 5.3 Layanan Tes Bahasa
Menampilkan jenis tes bahasa yang tersedia beserta deskripsi layanan.

### 5.4 Jadwal Tes Bahasa
Menampilkan daftar tes yang berisi nama tes, tanggal, waktu, lokasi, kuota, dan status pendaftaran.

### 5.5 Informasi Tarif
Menampilkan jenis tes dan biaya yang harus dibayarkan.

### 5.6 Berita
Menampilkan berita dan kegiatan Unit Bahasa.

### 5.7 Pengumuman
Menampilkan informasi dan pengumuman penting.

### 5.8 Fasilitas
Menampilkan fasilitas yang tersedia di Unit Bahasa.

### 5.9 Footer dan Kontak
Menampilkan alamat, email, nomor telepon, dan informasi media sosial.

## 6. Fitur Halaman Admin

1. Login dan logout.
2. Dashboard admin.
3. CRUD jadwal tes bahasa.
4. CRUD informasi tarif.
5. CRUD berita.
6. CRUD pengumuman.
7. CRUD layanan tes bahasa.
8. CRUD sambutan.
9. CRUD visi dan misi.
10. CRUD fasilitas.
11. Manajemen pengguna.
12. Pengaturan website.

## 7. Modul Khusus Project

Nama Modul: Jadwal Tes Bahasa

Nama Tabel Utama: language_tests

Modul ini digunakan untuk mengelola informasi pelaksanaan tes bahasa.

Data yang dikelola:
- Nama tes bahasa.
- Deskripsi tes.
- Tanggal pelaksanaan.
- Waktu pelaksanaan.
- Lokasi tes.
- Kuota peserta.
- Tarif tes.
- Status tes.
- Informasi pendaftaran.

Fitur modul:
- Menampilkan jadwal tes kepada pengunjung.
- Menambahkan jadwal tes.
- Mengubah jadwal tes.
- Menghapus jadwal tes.
- Melihat detail jadwal.
- Mencari dan memfilter jadwal tes.
- Mengelola informasi tarif.

## 8. Hak Akses Pengguna

### Admin
- Mengakses seluruh halaman admin.
- Mengelola seluruh konten.
- Mengelola jadwal dan tarif tes.
- Mengelola pengguna.
- Mengatur website.

### Editor
- Mengelola konten yang diberikan kepadanya.
- Mengelola jadwal dan informasi tes sesuai permission.
- Tidak boleh mengelola pengguna.
- Tidak boleh mengakses fitur khusus admin tanpa izin.

## 9. Rancangan Database

Tabel utama yang direncanakan:

1. users: menyimpan data pengguna.
2. language_tests: menyimpan jadwal tes bahasa dan informasi tarif.
3. news: menyimpan berita.
4. announcements: menyimpan pengumuman.
5. facilities: menyimpan fasilitas.
6. site_settings: menyimpan pengaturan website.

Tabel pendukung dapat ditambahkan sesuai kebutuhan sistem.

## 10. Validasi dan Keamanan

- Validasi data dilakukan di sisi server.
- Password disimpan menggunakan hashing.
- Halaman admin wajib menggunakan autentikasi.
- Hak akses menggunakan role dan permission.
- Editor dilarang mengelola pengguna.
- Slug konten publik harus unik.
- Data ditampilkan menggunakan pagination.
- File .env dan API key tidak boleh diunggah ke GitHub.

## 11. Kriteria Keberhasilan

1. Website dapat diakses melalui browser.
2. Halaman publik menampilkan informasi Unit Bahasa.
3. Jadwal tes bahasa dapat dikelola melalui admin.
4. Informasi tarif dapat ditampilkan dan dikelola.
5. Login dan logout berjalan dengan baik.
6. Role admin dan editor berjalan sesuai hak akses.
7. Tersedia minimal empat tabel utama selain users.
8. Terdapat minimal lima feature test.
9. Editor mendapatkan respons 403 saat mengakses manajemen pengguna.
10. Website responsif pada layar 360 px dan 1366 px.
11. Database online menggunakan PostgreSQL Supabase.
12. Gambar dapat disimpan melalui Supabase Storage.
13. Website berhasil di-deploy ke Vercel.

## 12. Target Pengguna

- Mahasiswa.
- Calon peserta tes bahasa.
- Dosen dan tenaga kependidikan.
- Masyarakat umum.
- Admin dan pengelola Unit Bahasa.

## 13. Batasan Proyek

Website berfokus pada penyampaian informasi Unit Bahasa dan pengelolaan jadwal tes serta tarif. Fitur transaksi pembayaran online tidak termasuk dalam kebutuhan utama proyek ini.