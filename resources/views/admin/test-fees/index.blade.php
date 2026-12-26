@extends('layouts.admin')

@section('title', 'Pengelolaan Tarif Tes - Admin')
@section('page_title', 'Pengelolaan Tarif Tes')
@section('page_subtitle', 'Kelola informasi biaya layanan tes bahasa')

@section('content')
    <section class="rounded-lg border border-outline-variant bg-surface shadow-sm">
        <div class="flex flex-col gap-4 border-b border-outline-variant p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <h2 class="font-display text-xl font-bold text-primary">Daftar Tarif Tes</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Lihat, tambah, ubah, atau hapus tarif layanan tes bahasa.</p>
            </div>
            <a href="{{ route('admin.test-fees.create') }}"
               class="inline-flex items-center justify-center gap-2 self-start rounded-md bg-primary px-4 py-2.5 text-sm font-semibold text-on-primary shadow-sm transition hover:bg-primary-container">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                <span>Tambah Tarif</span>
            </a>
        </div>

        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[760px] border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface-container-low">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">No.</th>
                        <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Nama Tes</th>
                        <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Keterangan</th>
                        <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Tarif</th>
                        <th scope="col" class="px-5 py-3.5 text-sm font-semibold text-on-surface">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right text-sm font-semibold text-on-surface">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($testFees as $fee)
                        <tr class="transition-colors hover:bg-surface-container-low/60">
                            <td class="px-5 py-4 text-sm text-on-surface-variant tabular-nums">{{ $testFees->firstItem() + $loop->index }}</td>
                            <td class="px-5 py-4 text-sm font-semibold text-on-surface">{{ $fee->test_name }}</td>
                            <td class="px-5 py-4 text-sm text-on-surface-variant">{{ $fee->description ?: '-' }}</td>
                            <td class="px-5 py-4 text-sm font-semibold text-primary tabular-nums">Rp {{ number_format((float) $fee->fee, 0, ',', '.') }}</td>
                            <td class="px-5 py-4">
                                @if ($fee->status === 'aktif')
                                    <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-xs font-semibold text-on-success-container">Aktif</span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-surface-container-high px-2.5 py-1 text-xs font-semibold text-on-surface-variant">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.test-fees.edit', $fee) }}"
                                       class="inline-flex items-center gap-1 rounded-md border border-outline-variant px-3 py-1.5 text-xs font-semibold text-primary transition hover:bg-surface-container-low">
                                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.test-fees.destroy', $fee) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-1.5 text-xs font-semibold text-error transition hover:bg-error-container">
                                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mx-auto max-w-md">
                                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-container text-primary">
                                        <span class="material-symbols-outlined" aria-hidden="true">payments</span>
                                    </div>
                                    <p class="mt-4 text-sm font-semibold text-on-surface">Belum ada data tarif tes.</p>
                                    <p class="mt-1 text-sm text-on-surface-variant">Tambahkan tarif agar informasi biaya tampil di website.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col gap-3 p-4 md:hidden">
            @forelse ($testFees as $fee)
                <article class="rounded-lg border border-outline-variant bg-surface-container-low/30 p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-on-surface-variant">#{{ $testFees->firstItem() + $loop->index }}</p>
                            <h3 class="mt-1 text-sm font-bold text-on-surface">{{ $fee->test_name }}</h3>
                            <p class="mt-1 text-xs text-on-surface-variant">{{ $fee->description ?: '-' }}</p>
                            <p class="mt-2 text-sm font-semibold text-primary tabular-nums">Rp {{ number_format((float) $fee->fee, 0, ',', '.') }}</p>
                        </div>
                        <div class="shrink-0">
                            @if ($fee->status === 'aktif')
                                <span class="inline-flex items-center rounded-full bg-success-container px-2.5 py-1 text-[11px] font-semibold text-on-success-container">Aktif</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-surface-container-high px-2.5 py-1 text-[11px] font-semibold text-on-surface-variant">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-outline-variant pt-3">
                        <a href="{{ route('admin.test-fees.edit', $fee) }}" class="inline-flex flex-1 items-center justify-center gap-1 rounded-md border border-outline-variant bg-surface px-3 py-2 text-xs font-semibold text-primary">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span><span>Edit</span>
                        </a>
                        <form action="{{ route('admin.test-fees.destroy', $fee) }}" method="POST" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus tarif ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex w-full items-center justify-center gap-1 rounded-md border border-error/20 bg-error-container/30 px-3 py-2 text-xs font-semibold text-error">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span><span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-lg border border-dashed border-outline-variant p-8 text-center text-sm text-on-surface-variant">Belum ada data tarif tes.</div>
            @endforelse
        </div>

        @if ($testFees->hasPages())
            <div class="border-t border-outline-variant px-5 py-4">{{ $testFees->links() }}</div>
        @endif
    </section>
@endsection
