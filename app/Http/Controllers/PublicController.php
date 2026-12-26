<?php

namespace App\Http\Controllers;

use App\Models\LanguageTest;
use App\Models\TestFee;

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

        return view('public.beranda', compact(
            'languageTests',
            'testFees'
        ));
    }
}