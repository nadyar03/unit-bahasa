<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    public function edit()
    {
        $tableReady = Schema::hasTable('site_settings');
        $setting = $tableReady ? SiteSetting::query()->first() : null;

        return view('admin.settings.edit', compact('setting', 'tableReady'));
    }

    public function update(Request $request)
    {
        if (! Schema::hasTable('site_settings')) {
            return back()->with('error', 'Tabel pengaturan belum tersedia. Jalankan migration setelah mendapat persetujuan.');
        }

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'about_text' => ['nullable', 'string', 'max:5000'],
            'address' => ['nullable', 'string', 'max:500'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'office_hours' => ['nullable', 'string', 'max:255'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'footer_note' => ['nullable', 'string', 'max:500'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $setting = SiteSetting::query()->first() ?? new SiteSetting();

        if ($request->hasFile('logo')) {
            $oldPath = $setting->logo_path;
            $validated['logo_path'] = $request->file('logo')->store('settings', 'supabase');
            if ($oldPath) {
                Storage::disk('supabase')->delete($oldPath);
            }
        }

        unset($validated['logo']);
        $setting->fill($validated);
        $setting->save();

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
