@if (session('success'))
    <div class="flex items-start gap-3 rounded-lg border border-success/20 bg-success-container px-4 py-3 text-sm text-on-success-container" role="status">
        <span class="material-symbols-outlined mt-0.5 text-[18px] text-success" aria-hidden="true">check_circle</span>
        <p>{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div class="flex items-start gap-3 rounded-lg border border-error/20 bg-error-container px-4 py-3 text-sm text-on-error-container" role="alert">
        <span class="material-symbols-outlined mt-0.5 text-[18px] text-error" aria-hidden="true">error</span>
        <p>{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="rounded-lg border border-error/20 bg-error-container px-4 py-3 text-sm text-on-error-container" role="alert">
        <div class="flex items-start gap-3">
            <span class="material-symbols-outlined mt-0.5 text-[18px] text-error" aria-hidden="true">error</span>
            <div>
                <p class="font-semibold">Periksa kembali data berikut:</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif
