# AGENTS.md

## Project Identity
Project ini adalah Portal Website Unit Bahasa untuk UAS mata kuliah WEB Teknik Informatika Semester III, nomor project 27.

## Main Objective
Membangun portal Unit Bahasa yang menyediakan informasi layanan tes bahasa, jadwal tes, tarif, berita, pengumuman, dan profil Unit Bahasa.

## Mandatory Technology
- Laravel 13
- PHP 8.3+
- Blade Template
- Tailwind CSS
- Alpine.js
- MySQL untuk pengembangan lokal
- PostgreSQL melalui Supabase untuk produksi
- Supabase Storage untuk penyimpanan gambar

## Development Rules
1. Baca PRD.md sebelum mengerjakan fitur.
2. Gunakan Laravel 13 dan struktur kode sesuai standar Laravel.
3. Gunakan Blade untuk halaman website.
4. Gunakan Tailwind CSS untuk styling.
5. Gunakan Alpine.js untuk interaksi sederhana.
6. Gunakan migration dan seeder untuk pengelolaan database.
7. Jangan menghapus data atau tabel yang sudah ada tanpa persetujuan.
8. Jangan menjalankan migrate:fresh pada database yang berisi data penting.
9. Gunakan validasi server untuk setiap form.
10. Gunakan pagination untuk daftar data.
11. Pastikan slug konten publik unik.
12. Terapkan autentikasi, role, dan permission pada halaman admin.
13. Editor tidak boleh mengelola pengguna.
14. Gunakan kode yang mudah dibaca dan dipahami mahasiswa pemula.
15. Jangan membuat fitur di luar PRD tanpa persetujuan.

## Main Modules
- Dashboard
- Profil Unit Bahasa
- Layanan Tes Bahasa
- Jadwal Tes Bahasa
- Informasi Tarif
- Berita
- Pengumuman
- Visi dan Misi
- Fasilitas
- Manajemen Pengguna
- Pengaturan Website

## Special Module
Nama tabel utama: language_tests.

Modul khusus wajib memiliki fitur CRUD untuk mengelola:
- Nama tes.
- Deskripsi tes.
- Tanggal pelaksanaan.
- Waktu pelaksanaan.
- Lokasi.
- Kuota.
- Tarif.
- Status tes.

## User Roles
Admin:
- Memiliki akses seluruh modul.
- Dapat mengelola pengguna.

Editor:
- Hanya dapat mengelola konten sesuai permission.
- Tidak boleh mengelola pengguna.
- Tidak boleh mengakses fitur yang tidak diizinkan.

## Testing Requirements
- Minimal lima feature test.
- Uji autentikasi.
- Uji CRUD.
- Uji validasi.
- Uji hak akses editor.
- Pastikan editor menerima HTTP 403 ketika membuka manajemen pengguna.

## Responsive Design
Pastikan tampilan berjalan baik pada:
- Mobile: 360 px.
- Desktop: 1366 px.

## Security
- Jangan mengunggah file .env ke GitHub.
- Jangan menampilkan password atau API key.
- Gunakan password hashing.
- Validasi seluruh input pengguna.

## Agent Workflow
1. Periksa kondisi project sebelum mengubah kode.
2. Buat rencana sebelum implementasi.
3. Kerjakan fitur secara bertahap.
4. Jalankan pengujian setelah implementasi.
5. Laporkan file yang dibuat atau diubah.
6. Jelaskan cara kerja kode yang dihasilkan.
7. Jangan mengklaim fitur berhasil jika belum diuji.