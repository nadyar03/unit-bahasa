<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestServiceController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('test_services');
        $services = $tableReady ? TestService::query()->orderBy('sort_order')->latest()->paginate(10) : collect();
        return view('admin.services.index', compact('services', 'tableReady'));
    }

    public function create()
    {
        $tableReady = Schema::hasTable('test_services');
        return view('admin.services.create', compact('tableReady'));
    }

    public function store(Request $request)
    {
        if (! Schema::hasTable('test_services')) {
            return back()->with('error', 'Tabel layanan tes belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:255'],
            'requirements' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('services', 'supabase');
        }
        unset($validated['image']);
        TestService::create($validated);
        return redirect()->route('admin.services.index')->with('success', 'Layanan tes berhasil ditambahkan.');
    }

    public function edit(TestService $service)
    {
        $tableReady = Schema::hasTable('test_services');
        return view('admin.services.edit', compact('service', 'tableReady'));
    }

    public function update(Request $request, TestService $service)
    {
        if (! Schema::hasTable('test_services')) {
            return back()->with('error', 'Tabel layanan tes belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        }
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['nullable', 'string', 'max:255'],
            'requirements' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['slug'] = $this->uniqueSlug($validated['name'], $service->id);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        if ($request->hasFile('image')) {
            $old = $service->image_path;
            $validated['image_path'] = $request->file('image')->store('services', 'supabase');
            if ($old && !str_starts_with($old, 'images/')) {
                try { Storage::disk('supabase')->delete($old); } catch (\Throwable $e) {}
            }
        }
        unset($validated['image']);
        $service->update($validated);
        return redirect()->route('admin.services.index')->with('success', 'Layanan tes berhasil diperbarui.');
    }

    public function destroy(TestService $service)
    {
        if (! Schema::hasTable('test_services')) {
            return back()->with('error', 'Tabel layanan tes belum tersedia.');
        }
        if ($service->image_path && !str_starts_with($service->image_path, 'images/')) {
            try { Storage::disk('supabase')->delete($service->image_path); } catch (\Throwable $e) {}
        }
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Layanan tes berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 1;
        while (TestService::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }
        return $slug;
    }
}
