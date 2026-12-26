@extends('layouts.admin')
@section('title', 'Layanan Tes - Admin')
@section('page_title', 'Layanan Tes')
@section('page_subtitle', 'Kelola katalog layanan tes bahasa yang tampil di website')
@section('content')
    @if (! $tableReady)
        <div class="rounded-lg border border-warning/30 bg-warning-container px-5 py-4 text-sm text-on-warning-container">
            <p class="font-semibold">Tabel layanan tes belum tersedia di database.</p>
            <p class="mt-1">Halaman dan formulir sudah siap. Data dapat disimpan setelah migration <code>test_services</code> dijalankan dengan persetujuan Anda (tanpa <code>migrate:fresh</code>).</p>
        </div>
    @endif
    <section class="rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-col gap-4 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="font-display text-xl font-bold text-primary">Daftar Layanan Tes</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Katalog layanan (berbeda dari Jadwal Tes). Biaya yang diisi bersifat data demonstrasi dan dapat diubah.</p>
            </div>
            <a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span><span>Tambah Layanan</span>
            </a>
        </div>
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[920px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Layanan</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Biaya (Demo)</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Durasi/Ketentuan</th>
                        <th class="px-5 py-3.5 text-sm font-semibold text-on-surface">Status</th>
                        <th class="px-5 py-3.5 text-right text-sm font-semibold text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($services as $service)
                        <tr class="transition-colors hover:bg-surface-container-low/60">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="h-12 w-16 rounded-md border border-outline-variant object-cover bg-surface-container-low" onerror="this.src='{{ asset('images/services/inggris.svg') }}'">
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-on-surface">{{ $service->name }}</p>
                                        <p class="mt-0.5 text-xs text-on-surface-variant">{{ $service->short_description ?: '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold text-primary tabular-nums">{{ $service->formatted_price }}</td>
                            <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $service->duration ?: '-' }}</td>
                            <td class="px-5 py-4">
                                @if ($service->is_active)
                                    <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-xs font-semibold text-on-success-container">Aktif</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-surface-container-high px-2.5 py-1 text-xs font-semibold text-on-surface-variant">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex items-center gap-1 rounded-md border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-surface-container-low"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-1.5 text-xs font-semibold text-error transition hover:bg-error-container"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-on-surface-variant">
                            <p class="font-semibold text-on-surface">Belum ada data layanan tes.</p>
                            <p class="mt-1">{{ $tableReady ? 'Klik "Tambah Layanan" untuk menambahkan data.' : 'Data akan muncul setelah migration dijalankan dan data ditambahkan.' }}</p>
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="flex flex-col gap-3 p-4 md:hidden">
            @forelse ($services as $service)
                <article class="rounded-lg border border-outline-variant bg-surface-container-low/30 p-4">
                    <div class="flex gap-3">
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="h-20 w-24 shrink-0 rounded-md border border-outline-variant object-cover bg-surface-container-low" onerror="this.src='{{ asset('images/services/inggris.svg') }}'">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="text-sm font-bold text-on-surface">{{ $service->name }}</h3>
                                <span class="inline-flex shrink-0 items-center rounded-full {{ $service->is_active ? 'bg-success-container text-on-success-container' : 'bg-surface-container-high text-on-surface-variant' }} px-2.5 py-1 text-[11px] font-semibold">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </div>
                            <p class="mt-1 text-xs text-on-surface-variant">{{ $service->short_description ?: '-' }}</p>
                            <p class="mt-2 text-sm font-semibold text-primary">{{ $service->formatted_price }}</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-3">
                        <a href="{{ route('admin.services.edit', $service) }}" class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-outline-variant bg-surface px-3 py-2 text-xs font-semibold text-primary"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span></a>
                        <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">@csrf @method('DELETE')<button type="submit" class="inline-flex w-full items-center justify-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-2 text-xs font-semibold text-error"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span></button></form>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-outline-variant p-8 text-center text-sm text-on-surface-variant">Belum ada data layanan tes.</div>
            @endforelse
        </div>
        @if ($tableReady && $services instanceof \Illuminate\Pagination\LengthAwarePaginator && $services->hasPages())
            <div class="border-t border-outline-variant px-5 py-4">{{ $services->links() }}</div>
        @endif
    </section>
@endsection
