<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Gallery;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\TestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    public function index()
    {
        $languageTests = LanguageTest::where('status', 'tersedia')
            ->whereDate('test_date', '>=', now()->toDateString())
            ->orderBy('test_date', 'asc')
            ->get();

        $testTariffs = LanguageTest::orderBy('test_name')->orderBy('test_date', 'desc')->get();

        $services = Schema::hasTable('test_services')
            ? TestService::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get()
            : collect();

        $posts = Schema::hasTable('posts')
            ? Post::published()->latest('published_at')->latest()->take(4)->get()
            : collect();

        $galleries = Schema::hasTable('galleries')
            ? Gallery::where('is_published', true)->orderBy('sort_order')->latest()->take(6)->get()
            : collect();

        $facilities = Schema::hasTable('facilities')
            ? Facility::where('is_active', true)->orderBy('sort_order')->latest()->take(6)->get()
            : collect();

        $setting = Schema::hasTable('site_settings') ? SiteSetting::query()->first() : null;

        return view('public.beranda', compact(
            'languageTests',
            'testTariffs',
            'services',
            'posts',
            'galleries',
            'facilities',
            'setting'
        ));
    }

    public function showService(TestService $service)
    {
        abort_unless($service->is_active, 404);

        $setting = Schema::hasTable('site_settings') ? SiteSetting::query()->first() : null;
        $otherServices = TestService::where('is_active', true)
            ->where('id', '!=', $service->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('public.layanan-show', compact('service', 'setting', 'otherServices'));
    }

    public function newsIndex(Request $request)
    {
        $type = $request->query('type');
        $search = $request->query('q');
        $setting = Schema::hasTable('site_settings') ? SiteSetting::query()->first() : null;

        $posts = Schema::hasTable('posts')
            ? Post::published()
                ->when(in_array($type, ['berita', 'pengumuman'], true), fn ($q) => $q->where('type', $type))
                ->when($search, fn ($q) => $q->where(function ($qq) use ($search) {
                    $qq->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                }))
                ->latest('published_at')
                ->latest()
                ->paginate(9)
                ->withQueryString()
            : collect();

        return view('public.berita-index', compact('posts', 'type', 'search', 'setting'));
    }

    public function newsShow(Post $post)
    {
        abort_unless($post->is_published && $post->published_at && $post->published_at <= now(), 404);

        $setting = Schema::hasTable('site_settings') ? SiteSetting::query()->first() : null;
        $relatedPosts = Schema::hasTable('posts')
            ? Post::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get()
            : collect();

        return view('public.berita-show', compact('post', 'relatedPosts', 'setting'));
    }
}
