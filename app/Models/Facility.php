<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Facility extends Model
{
    protected $fillable = [
        'name', 'description', 'image_path', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            $name = strtolower($this->name ?? '');
            if (str_contains($name, 'lab') || str_contains($name, 'komputer') || str_contains($name, 'audio')) {
                return asset('images/facilities/lab.jpg');
            }
            return asset('images/facilities/classroom.jpg');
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

        return asset('images/facilities/classroom.jpg');
    }
}
