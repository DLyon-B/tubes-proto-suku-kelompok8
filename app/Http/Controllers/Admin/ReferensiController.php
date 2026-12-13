<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referensi;
use App\Models\Suku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReferensiController extends Controller
{
    public function store(Request $request, Suku $suku): RedirectResponse
    {
        $validated = $request->validate([
            'judul_sumber' => ['required', 'string', 'max:255'],
            'tahun' => ['nullable', 'string', 'max:10'],
            'tautan' => ['nullable', 'url', 'max:500'],
        ]);

        $suku->referensis()->create($validated);

        return back()->with('success', 'Referensi berhasil ditambahkan.');
    }

    public function destroy(Referensi $referensi): RedirectResponse
    {
        $referensi->delete();

        return back()->with('success', 'Referensi berhasil dihapus.');
    }
}