<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'excerpt', 'content', 'image_path', 'is_published', 'published_at', 'author_id',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getCoverImagePathAttribute(): ?string
    {
        return $this->image_path;
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        if (str_starts_with($this->image_path, 'images/') || str_starts_with($this->image_path, 'http')) {
            return str_starts_with($this->image_path, 'http') ? $this->image_path : asset($this->image_path);
        }

        try {
            return Storage::disk('supabase')->url($this->image_path);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'pengumuman' ? 'Pengumuman' : 'Berita';
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
