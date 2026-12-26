<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Gallery;
use App\Models\LanguageTest;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\TestFee;
use App\Models\TestService;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    public function index()
    {
        $languageTests = LanguageTest::where('status', 'tersedia')
            ->whereDate('test_date', '>=', now()->toDateString())
            ->orderBy('test_date', 'asc')
            ->get();

        $testFees = TestFee::where('status', 'aktif')
            ->latest()
            ->get();

        $services = Schema::hasTable('test_services')
            ? TestService::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get()
            : collect();

        $posts = Schema::hasTable('posts')
            ? Post::where('is_published', true)->latest('published_at')->latest()->take(4)->get()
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
            'testFees',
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
}
