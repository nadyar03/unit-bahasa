<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestFee;
use Illuminate\Http\Request;

class TestFeeController extends Controller
{
    public function index()
    {
        $testFees = TestFee::latest()->paginate(10);

        return view('admin.test-fees.index', compact('testFees'));
    }

    public function create()
    {
        return view('admin.test-fees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        TestFee::create($validated);

        return redirect()
            ->route('admin.test-fees.index')
            ->with('success', 'Tarif tes berhasil ditambahkan.');
    }

    public function edit(TestFee $testFee)
    {
        return view('admin.test-fees.edit', compact('testFee'));
    }

    public function update(Request $request, TestFee $testFee)
    {
        $validated = $request->validate([
            'test_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $testFee->update($validated);

        return redirect()
            ->route('admin.test-fees.index')
            ->with('success', 'Tarif tes berhasil diperbarui.');
    }

    public function destroy(TestFee $testFee)
    {
        $testFee->delete();

        return redirect()
            ->route('admin.test-fees.index')
            ->with('success', 'Tarif tes berhasil dihapus.');
    }
}