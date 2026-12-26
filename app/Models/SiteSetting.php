<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_tagline',
        'logo_path',
        'hero_title',
        'hero_subtitle',
        'about_text',
        'address',
        'email',
        'phone',
        'whatsapp',
        'office_hours',
        'maps_url',
        'footer_note',
    ];

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo_path) {
            return null;
        }

        if (str_starts_with($this->logo_path, 'images/')) {
            return asset($this->logo_path);
        }

        try {
            return Storage::disk('supabase')->url($this->logo_path);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
