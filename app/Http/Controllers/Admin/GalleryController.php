<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('galleries');
        $galleries = $tableReady ? Gallery::query()->orderBy('sort_order')->latest()->paginate(12) : collect();
        return view('admin.galleries.index', compact('galleries', 'tableReady'));
    }

    public function create()
    {
        return view('admin.galleries.create', ['tableReady' => Schema::hasTable('galleries')]);
    }

    public function store(Request $request)
    {
        if (! Schema::hasTable('galleries')) return back()->with('error', 'Tabel galeri belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $validated['image_path'] = $request->file('image')->store('galleries', 'supabase');
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        unset($validated['image']);
        Gallery::create($validated);
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', ['gallery' => $gallery, 'tableReady' => Schema::hasTable('galleries')]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        if (! Schema::hasTable('galleries')) return back()->with('error', 'Tabel galeri belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'caption' => ['nullable', 'string', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('image')) {
            $old = $gallery->image_path;
            $validated['image_path'] = $request->file('image')->store('galleries', 'supabase');
            if ($old) Storage::disk('supabase')->delete($old);
        }
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        unset($validated['image']);
        $gallery->update($validated);
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if (! Schema::hasTable('galleries')) return back()->with('error', 'Tabel galeri belum tersedia.');
        if ($gallery->image_path) Storage::disk('supabase')->delete($gallery->image_path);
        $gallery->delete();
        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
