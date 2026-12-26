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

            try {
                return Storage::disk('supabase')->url($this->image_path);
            } catch (\Throwable $e) {
                // Fallback to local public path if available
                if (file_exists(public_path($this->image_path))) {
                    return asset($this->image_path);
                }
            }
        }

        return asset('images/services/inggris.svg');
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->price === null) {
            return 'Hubungi admin untuk informasi tarif';
        }

        if ((float) $this->price === 0.0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format((float) $this->price, 0, ',', '.');
    }
}
