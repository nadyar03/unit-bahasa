<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    protected $fillable = [
        'title', 'caption', 'image_path', 'is_published', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            $defaults = [
                'images/gallery/gallery-1.jpg',
                'images/gallery/gallery-2.jpg',
                'images/gallery/gallery-3.jpg',
                'images/gallery/gallery-4.jpg',
                'images/gallery/gallery-5.jpg',
                'images/gallery/gallery-6.jpg',
            ];
            $index = abs(crc32((string) ($this->id ?? $this->title ?? 'gallery'))) % count($defaults);
            return asset($defaults[$index]);
        }

        if (str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, '/images/')) {
            return asset(ltrim($this->image_path, '/'));
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        try {
            return Storage::disk('supabase')->url($this->image_path);
        } catch (\Throwable $e) {
            if (file_exists(public_path($this->image_path))) {
                return asset($this->image_path);
            }
        }

        $defaults = [
            'images/gallery/gallery-1.jpg',
            'images/gallery/gallery-2.jpg',
            'images/gallery/gallery-3.jpg',
            'images/gallery/gallery-4.jpg',
            'images/gallery/gallery-5.jpg',
            'images/gallery/gallery-6.jpg',
        ];
        $index = abs(crc32((string) ($this->id ?? $this->title ?? 'gallery'))) % count($defaults);
        return asset($defaults[$index]);
    }
}
