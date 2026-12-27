<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('posts');
        $type = $request->query('type');
        $search = $request->query('q');
        $posts = $tableReady
            ? Post::query()
                ->when(in_array($type, ['berita', 'pengumuman'], true), fn ($q) => $q->where('type', $type))
                ->when($search, fn ($q) => $q->where(function ($qq) use ($search) {
                    $qq->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                }))
                ->latest('published_at')
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('admin.posts.index', compact('posts', 'tableReady', 'type', 'search'));
    }

    public function create()
    {
        return view('admin.posts.create', ['tableReady' => Schema::hasTable('posts')]);
    }

    public function store(Request $request)
    {
        if (! Schema::hasTable('posts')) {
            return back()->with('error', 'Tabel berita/pengumuman belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:berita,pengumuman'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $publishedAtInput = $request->input('published_at');
        $validated['published_at'] = $validated['is_published']
            ? (filled($publishedAtInput) ? $publishedAtInput : now())
            : null;
        $validated['author_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('posts', 'supabase');
        }
        unset($validated['image']);

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.edit', ['post' => $post, 'tableReady' => Schema::hasTable('posts')]);
    }

    public function update(Request $request, Post $post)
    {
        if (! Schema::hasTable('posts')) {
            return back()->with('error', 'Tabel berita/pengumuman belum tersedia. Jalankan migration setelah mendapat persetujuan.')->withInput();
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:berita,pengumuman'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['slug'] = $this->uniqueSlug($validated['title'], $post->id);
        $validated['is_published'] = $request->boolean('is_published');
        $publishedAtInput = $request->input('published_at');
        $validated['published_at'] = $validated['is_published']
            ? (filled($publishedAtInput) ? $publishedAtInput : ($post->published_at ?? now()))
            : null;

        if ($request->hasFile('image')) {
            $old = $post->image_path;
            $validated['image_path'] = $request->file('image')->store('posts', 'supabase');
            if ($old) {
                try { Storage::disk('supabase')->delete($old); } catch (\Throwable $e) {}
            }
        }
        unset($validated['image']);

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if (! Schema::hasTable('posts')) {
            return back()->with('error', 'Tabel berita/pengumuman belum tersedia.');
        }

        if ($post->image_path) {
            try { Storage::disk('supabase')->delete($post->image_path); } catch (\Throwable $e) {}
        }
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Konten berhasil dihapus.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base !== '' ? $base : 'konten';
        $i = 1;
        while (Post::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
