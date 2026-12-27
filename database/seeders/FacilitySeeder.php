<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('facilities')) {
            return;
        }

        $items = [
            [
                'name' => 'Ruang Kelas Bahasa',
                'description' => 'Ruangan pembelajaran yang nyaman untuk mendukung kegiatan kursus, pelatihan, dan pembelajaran bahasa.',
                'image_path' => 'images/facilities/ruang-kelas.jpg',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Laboratorium Bahasa',
                'description' => 'Ruangan yang dilengkapi sarana pembelajaran untuk mendukung latihan menyimak, berbicara, dan kemampuan berbahasa.',
                'image_path' => 'images/facilities/lab-bahasa.jpg',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Komputer',
                'description' => 'Fasilitas komputer untuk mendukung pelaksanaan tes bahasa dan kegiatan pembelajaran berbasis teknologi.',
                'image_path' => 'images/facilities/ruang-komputer.jpg',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Tes Bahasa',
                'description' => 'Ruangan khusus untuk pelaksanaan tes kemampuan bahasa dengan suasana yang tertib dan kondusif.',
                'image_path' => 'images/facilities/ruang-tes.jpg',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Ruang Pelayanan',
                'description' => 'Area pelayanan untuk membantu pengunjung mendapatkan informasi, konsultasi, dan pendaftaran layanan Unit Bahasa.',
                'image_path' => 'images/facilities/ruang-pelayanan.jpg',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Area Tunggu',
                'description' => 'Area yang nyaman bagi peserta tes dan pengunjung sebelum mendapatkan pelayanan atau mengikuti kegiatan.',
                'image_path' => 'images/facilities/area-tunggu.jpg',
                'sort_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            $exists = Facility::query()->where('name', $item['name'])->exists();
            if (! $exists) {
                Facility::create($item);
            }
        }
    }
}
