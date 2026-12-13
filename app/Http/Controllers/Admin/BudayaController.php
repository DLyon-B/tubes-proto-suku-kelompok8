<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Budaya;
use App\Models\Suku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BudayaController extends Controller
{
    public function store(Request $request, Suku $suku): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:100'],
            'nama_budaya' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $suku->budayas()->create($validated);

        return back()->with('success', 'Data budaya berhasil ditambahkan.');
    }

    public function destroy(Budaya $budaya): RedirectResponse
    {
        $budaya->delete();

        return back()->with('success', 'Data budaya berhasil dihapus.');
    }
}