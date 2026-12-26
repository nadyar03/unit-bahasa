<?php

namespace Database\Seeders;

use App\Models\TestService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TestServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Tes Kemampuan Bahasa Inggris',
                'short_description' => 'Ukur kemampuan bahasa Inggris umum untuk kebutuhan akademik dan kerja.',
                'description' => "Layanan tes kemampuan bahasa Inggris untuk mengetahui level listening, structure, dan reading. Cocok untuk mahasiswa, calon wisudawan, dan umum.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 150000,
                'duration' => '± 120 menit',
                'requirements' => 'Membawa identitas diri dan datang 30 menit sebelum tes.',
                'image_path' => 'images/services/inggris.svg',
                'sort_order' => 1,
            ],
            [
                'name' => 'TOEFL Prediction Test',
                'short_description' => 'Simulasi TOEFL untuk memprediksi skor sebelum tes resmi.',
                'description' => "Simulasi tes TOEFL dengan format prediksi skor untuk persiapan ujian resmi, pendaftaran beasiswa, atau syarat akademik.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 100000,
                'duration' => '± 120 menit',
                'requirements' => 'Pendaftaran H-1, membawa alat tulis dan identitas.',
                'image_path' => 'images/services/toefl.svg',
                'sort_order' => 2,
            ],
            [
                'name' => 'Kursus Bahasa Inggris',
                'short_description' => 'Kelas bahasa Inggris terstruktur untuk speaking, grammar, dan writing.',
                'description' => "Program kursus bahasa Inggris dengan materi bertahap untuk meningkatkan kemampuan komunikasi, tata bahasa, dan menulis.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 350000,
                'duration' => '8 pertemuan / bulan',
                'requirements' => 'Pendaftaran berdasarkan kuota kelas yang tersedia.',
                'image_path' => 'images/services/kursus-inggris.svg',
                'sort_order' => 3,
            ],
            [
                'name' => 'Kursus Bahasa Asing',
                'short_description' => 'Kelas bahasa asing (Arab/Jepang/Korea/Mandarin) sesuai program.',
                'description' => "Layanan kursus bahasa asing untuk pengenalan hingga penguatan dasar percakapan dan kosakata sesuai bahasa yang dibuka.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 400000,
                'duration' => '8 pertemuan / bulan',
                'requirements' => 'Pilihan bahasa mengikuti periode kelas yang dibuka.',
                'image_path' => 'images/services/kursus-asing.svg',
                'sort_order' => 4,
            ],
            [
                'name' => 'Penerjemahan Dokumen',
                'short_description' => 'Layanan penerjemahan dokumen akademik dan umum.',
                'description' => "Penerjemahan dokumen (abstrak, ijazah, transkrip, surat, atau dokumen umum) dengan penyesuaian bahasa yang rapi dan jelas.\n\nCatatan: Biaya ini merupakan data demonstrasi per dokumen/halaman dan dapat diubah melalui admin.",
                'price' => 75000,
                'duration' => '1–3 hari kerja',
                'requirements' => 'Kirim file dokumen yang jelas (PDF/Word).',
                'image_path' => 'images/services/terjemahan.svg',
                'sort_order' => 5,
            ],
            [
                'name' => 'Pelatihan Bahasa',
                'short_description' => 'Pelatihan/workshop bahasa untuk kelompok, kelas, atau instansi.',
                'description' => "Pelatihan bahasa tematik seperti academic writing, public speaking, atau persiapan tes untuk kelompok/instansi.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 500000,
                'duration' => '1 sesi (2–3 jam)',
                'requirements' => 'Jadwal dan materi menyesuaikan kebutuhan peserta.',
                'image_path' => 'images/services/pelatihan.svg',
                'sort_order' => 6,
            ],
            [
                'name' => 'Konsultasi Bahasa',
                'short_description' => 'Konsultasi kebutuhan belajar, tes, atau terjemahan bahasa.',
                'description' => "Sesi konsultasi untuk membantu memilih program tes, kursus, atau layanan bahasa yang sesuai kebutuhan Anda.\n\nCatatan: Biaya ini merupakan data demonstrasi dan dapat diubah melalui admin.",
                'price' => 0,
                'duration' => '30 menit',
                'requirements' => 'Reservasi jadwal konsultasi terlebih dahulu.',
                'image_path' => 'images/services/konsultasi.svg',
                'sort_order' => 7,
            ],
        ];

        foreach ($services as $service) {
            $service['slug'] = Str::slug($service['name']);
            $service['is_active'] = true;
            TestService::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }
    }
}
