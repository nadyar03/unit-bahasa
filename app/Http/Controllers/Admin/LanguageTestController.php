<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LanguageTest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LanguageTestController extends Controller
{
    public function index()
    {
        $languageTests = LanguageTest::latest()->paginate(10);

        return view('admin.language-tests.index', compact('languageTests'));
    }

    public function create()
    {
        return view('admin.language-tests.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'test_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:0',
            'fee' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:tersedia,penuh,ditutup',
        ]);

        $validated['slug'] = Str::slug($validated['test_name']) . '-' . uniqid();

        LanguageTest::create($validated);

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes berhasil ditambahkan.');
    }

    public function edit(LanguageTest $languageTest)
    {
        return view('admin.language-tests.edit', compact('languageTest'));
    }

    public function update(Request $request, LanguageTest $languageTest)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'test_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'required|string|max:255',
            'quota' => 'required|integer|min:0',
            'fee' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|in:tersedia,penuh,ditutup',
        ]);

        $validated['slug'] = Str::slug($validated['test_name']) . '-' . uniqid();

        $languageTest->update($validated);

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes berhasil diperbarui.');
    }

    public function destroy(LanguageTest $languageTest)
    {
        $languageTest->delete();

        return redirect()->route('admin.language-tests.index')
            ->with('success', 'Jadwal tes berhasil dihapus.');
    }
}