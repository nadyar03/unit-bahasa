@extends('layouts.admin')

@section('title', 'Edit Pengguna - Admin')
@section('page_title', 'Edit Pengguna')
@section('page_subtitle', 'Perbarui data akun pengguna')

@section('content')
    <div class="mb-2">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:text-primary-container">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span>Kembali ke Daftar Pengguna</span>
        </a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="rounded-lg border border-outline-variant bg-surface p-6 shadow-sm md:p-8">
        @csrf
        @method('PUT')
        <div class="flex flex-col gap-1 border-b border-outline-variant pb-5">
            <h2 class="font-display text-xl font-bold text-primary">Informasi Pengguna</h2>
            <p class="text-sm text-on-surface-variant">Perbarui data akun. Kosongkan password jika tidak ingin mengubahnya.</p>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-on-surface">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('name') border-error @enderror">
                @error('name') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-on-surface">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('email') border-error @enderror">
                @error('email') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="role" class="mb-2 block text-sm font-semibold text-on-surface">Peran</label>
                <select id="role" name="role" required class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('role') border-error @enderror">
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                    <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
                </select>
                <p class="mt-1.5 text-xs text-on-surface-variant">Editor tidak dapat mengakses Manajemen Pengguna dan Pengaturan Website.</p>
                @error('role') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div class="hidden md:block"></div>
            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-on-surface">Password Baru (opsional)</label>
                <input id="password" type="password" name="password" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 @error('password') border-error @enderror" placeholder="Kosongkan jika tidak diubah">
                @error('password') <p class="mt-1.5 text-sm text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-on-surface">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="w-full rounded-md border border-outline-variant bg-surface px-4 py-3 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-outline-variant pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-md border border-outline-variant bg-surface px-5 py-2.5 text-sm font-semibold text-on-surface transition hover:bg-surface-container-low">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span><span>Simpan Perubahan</span>
            </button>
        </div>
    </form>
@endsection
