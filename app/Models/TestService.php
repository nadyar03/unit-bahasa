<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TestService extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'duration',
        'requirements',
        'image_path',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function getImageUrlAttribute(): string
    {
        if ($this->image_path) {
            // Local public/demo asset
            if (str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, '/images/')) {
                return asset(ltrim($this->image_path, '/'));
            }

            if (str_starts_with($this->image_path, 'http')) {
                return $this->image_path;
            }

            try {
                return Storage::disk('supabase')->url($this->image_path);
            } catch (\Throwable $e) {
                // Fallback to local public path if available
                if (file_exists(public_path($this->image_path))) {
                    return asset($this->image_path);
                }
            }
        }

        $name = strtolower(($this->slug ?? '') . ' ' . ($this->name ?? ''));
        $map = [
            'toeic' => 'images/services/toefl.jpg',
            'toefl' => 'images/services/toefl.jpg',
            'ielts' => 'images/services/toefl.jpg',
            'terjemah' => 'images/services/terjemahan.jpg',
            'translate' => 'images/services/terjemahan.jpg',
            'penerjemahan' => 'images/services/terjemahan.jpg',
            'konsultasi' => 'images/services/konsultasi.jpg',
            'pelatihan' => 'images/services/pelatihan.jpg',
            'workshop' => 'images/services/pelatihan.jpg',
            'akademik' => 'images/services/pelatihan.jpg',
            'profesional' => 'images/services/pelatihan.jpg',
            'kursus' => 'images/services/kursus-inggris.jpg',
            'kelas' => 'images/services/kursus-inggris.jpg',
            'inggris' => 'images/services/kursus-inggris.jpg',
            'asing' => 'images/services/bahasa-asing.jpg',
            'arab' => 'images/services/bahasa-asing.jpg',
            'jepang' => 'images/services/bahasa-asing.jpg',
            'mandarin' => 'images/services/bahasa-asing.jpg',
            'korea' => 'images/services/bahasa-asing.jpg',
        ];

        foreach ($map as $key => $path) {
            if (str_contains($name, $key)) {
                return asset($path);
            }
        }

        return asset('images/services/general.jpg');
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return 'Hubungi Unit Bahasa';
        }

        if ((float) $this->price === 0.0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }
}
