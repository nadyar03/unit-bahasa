@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Admin')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun admin dan editor (khusus admin)')

@section('content')
    <section class="rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-col gap-4 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="font-display text-xl font-bold text-primary">Daftar Pengguna</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Atur akun yang dapat mengakses panel admin.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Nama</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Email</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Peran</th>
                        <th class="px-5 py-3.5 text-right text-sm font-semibold text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($users as $user)
                        <tr class="transition-colors hover:bg-surface-container-low/60">
                            <td class="px-5 py-4 text-sm font-semibold text-on-surface">
                                {{ $user->name }}
                                @if (auth()->id() === $user->id)
                                    <span class="ml-2 rounded-full bg-surface-container px-2 py-0.5 text-[10px] font-semibold text-on-surface-variant">Akun Anda</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-5 py-4">
                                @if ($user->role === 'admin')
                                    <span class="inline-flex items-center rounded-full bg-secondary-container px-2.5 py-1 text-xs font-semibold text-primary">Admin</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-surface-container-high px-2.5 py-1 text-xs font-semibold text-on-surface-variant">Editor</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex items-center gap-1 rounded-md border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-surface-container-low">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-1.5 text-xs font-semibold text-error transition hover:bg-error-container">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-on-surface-variant">Belum ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 p-4 md:hidden">
            @forelse ($users as $user)
                <article class="rounded-lg border border-outline-variant bg-surface-container-low/30 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h3 class="text-sm font-bold text-on-surface">{{ $user->name }}</h3>
                            <p class="mt-1 text-xs text-on-surface-variant break-all">{{ $user->email }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full {{ $user->role === 'admin' ? 'bg-secondary-container text-primary' : 'bg-surface-container-high text-on-surface-variant' }} px-2.5 py-1 text-[11px] font-semibold">{{ ucfirst($user->role) }}</span>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-outline-variant bg-surface px-3 py-2 text-xs font-semibold text-primary"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-2 text-xs font-semibold text-error"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-outline-variant p-8 text-center text-sm text-on-surface-variant">Belum ada pengguna.</div>
            @endforelse
        </div>

        @if ($users->hasPages())
            <div class="border-t border-outline-variant px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>
@endsection
