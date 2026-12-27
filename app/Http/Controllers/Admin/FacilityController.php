<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class FacilityController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('facilities');
        $facilities = $tableReady ? Facility::query()->orderBy('sort_order')->latest()->paginate(10) : collect();
        return view('admin.facilities.index', compact('facilities', 'tableReady'));
    }

    public function create()
    {
        return view('admin.facilities.create', ['tableReady' => Schema::hasTable('facilities')]);
    }

    public function store(Request $request)
    {
        if (! Schema::hasTable('facilities')) return back()->with('error', 'Tabel fasilitas belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('image')) $validated['image_path'] = $request->file('image')->store('facilities', 'supabase');
        $validated['is_active'] = $request->boolean('is_active');
        if ($request->filled('sort_order')) {
            $validated['sort_order'] = (int) $request->input('sort_order');
        } else {
            $max = Schema::hasTable('facilities') ? (int) Facility::max('sort_order') : 0;
            $validated['sort_order'] = $max + 1;
        }
        unset($validated['image']);
        Facility::create($validated);
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('admin.facilities.edit', ['facility' => $facility, 'tableReady' => Schema::hasTable('facilities')]);
    }

    public function update(Request $request, Facility $facility)
    {
        if (! Schema::hasTable('facilities')) return back()->with('error', 'Tabel fasilitas belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('image')) {
            $old = $facility->image_path;
            $validated['image_path'] = $request->file('image')->store('facilities', 'supabase');
            if ($old) {
                try { Storage::disk('supabase')->delete($old); } catch (\Throwable $e) {}
            }
        }
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        unset($validated['image']);
        $facility->update($validated);
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        if (! Schema::hasTable('facilities')) return back()->with('error', 'Tabel fasilitas belum tersedia.');
        if ($facility->image_path) {
            try { Storage::disk('supabase')->delete($facility->image_path); } catch (\Throwable $e) {}
        }
        $facility->delete();
        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
