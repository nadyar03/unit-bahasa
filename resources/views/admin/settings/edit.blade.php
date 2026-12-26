@extends('layouts.admin')

@section('title', 'Pengaturan Website - Admin')
@section('page_title', 'Pengaturan Website')
@section('page_subtitle', 'Kelola identitas dan informasi website (khusus admin)')

@section('content')
    @if (! $tableReady)
        <div class="rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container">
            <p class="font-semibold">Tabel pengaturan belum tersedia di database.</p>
            <p class="mt-1">Halaman ini sudah siap dipakai. Simpan data akan aktif setelah migration <code>site_settings</code> dijalankan dengan persetujuan Anda (tanpa <code>migrate:fresh</code>).</p>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h2 class="font-display text-xl font-bold text-primary">Identitas Website</h2>
            <p class="text-sm text-on-surface-variant">Informasi ini digunakan untuk tampilan publik dan admin.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="site_name" class="mb-2 block text-sm font-semibold text-on-surface">Nama Unit / Website</label>
                <input id="site_name" type="text" name="site_name" value="{{ old('site_name', $setting->site_name ?? 'Unit Bahasa') }}" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('site_name') border-error @enderror">
                @error('site_name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="site_tagline" class="mb-2 block text-sm font-semibold text-on-surface">Tagline</label>
                <input id="site_tagline" type="text" name="site_tagline" value="{{ old('site_tagline', $setting->site_tagline ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('site_tagline') border-error @enderror">
                @error('site_tagline') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="logo" class="mb-2 block text-sm font-semibold text-on-surface">Logo (opsional)</label>
                <input id="logo" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp" class="block w-full rounded-md border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface file:mr-4 file:rounded-md file:border-0 file:bg-secondary-container file:px-4 file:py-2 file:text-sm file:font-semibold file:text-primary">
                <p class="mt-1.5 text-xs text-on-surface-variant">JPG/PNG/WEBP, maks. 2MB. Disimpan ke Supabase Storage.</p>
                @if (!empty($setting?->logo_path))
                    <p class="mt-2 text-xs text-on-surface-variant">Logo saat ini: <span class="font-medium text-on-surface">{{ $setting->logo_path }}</span></p>
                @endif
                @error('logo') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h3 class="font-display text-lg font-bold text-primary">Beranda & Profil</h3>
            <p class="text-sm text-on-surface-variant">Konten utama yang tampil pada halaman publik.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5">
            <div>
                <label for="hero_title" class="mb-2 block text-sm font-semibold text-on-surface">Judul Hero</label>
                <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $setting->hero_title ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('hero_title') border-error @enderror">
                @error('hero_title') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="hero_subtitle" class="mb-2 block text-sm font-semibold text-on-surface">Subjudul Hero</label>
                <textarea id="hero_subtitle" name="hero_subtitle" rows="3" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('hero_subtitle') border-error @enderror">{{ old('hero_subtitle', $setting->hero_subtitle ?? '') }}</textarea>
                @error('hero_subtitle') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="about_text" class="mb-2 block text-sm font-semibold text-on-surface">Tentang Unit Bahasa</label>
                <textarea id="about_text" name="about_text" rows="5" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('about_text') border-error @enderror">{{ old('about_text', $setting->about_text ?? '') }}</textarea>
                @error('about_text') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h3 class="font-display text-lg font-bold text-primary">Kontak & Informasi</h3>
            <p class="text-sm text-on-surface-variant">Ditampilkan pada footer/kontak halaman publik.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div class="md:col-span-2">
                <label for="address" class="mb-2 block text-sm font-semibold text-on-surface">Alamat</label>
                <textarea id="address" name="address" rows="2" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('address') border-error @enderror">{{ old('address', $setting->address ?? '') }}</textarea>
                @error('address') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-on-surface">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $setting->email ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('email') border-error @enderror">
                @error('email') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="mb-2 block text-sm font-semibold text-on-surface">Telepon</label>
                <input id="phone" type="text" name="phone" value="{{ old('phone', $setting->phone ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('phone') border-error @enderror">
                @error('phone') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="whatsapp" class="mb-2 block text-sm font-semibold text-on-surface">WhatsApp</label>
                <input id="whatsapp" type="text" name="whatsapp" value="{{ old('whatsapp', $setting->whatsapp ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('whatsapp') border-error @enderror">
                @error('whatsapp') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="office_hours" class="mb-2 block text-sm font-semibold text-on-surface">Jam Layanan</label>
                <input id="office_hours" type="text" name="office_hours" value="{{ old('office_hours', $setting->office_hours ?? '') }}" placeholder="Contoh: Senin - Jumat, 08.00 - 16.00 WIB" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('office_hours') border-error @enderror">
                @error('office_hours') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="maps_url" class="mb-2 block text-sm font-semibold text-on-surface">URL Google Maps (opsional)</label>
                <input id="maps_url" type="url" name="maps_url" value="{{ old('maps_url', $setting->maps_url ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('maps_url') border-error @enderror">
                @error('maps_url') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2">
                <label for="footer_note" class="mb-2 block text-sm font-semibold text-on-surface">Catatan Footer</label>
                <input id="footer_note" type="text" name="footer_note" value="{{ old('footer_note', $setting->footer_note ?? '') }}" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('footer_note') border-error @enderror">
                @error('footer_note') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container {{ ! $tableReady ? 'opacity-60 cursor-not-allowed' : '' }}" {{ ! $tableReady ? 'disabled' : '' }}>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                <span>Simpan Pengaturan</span>
            </button>
        </div>
    </form>
@endsection
