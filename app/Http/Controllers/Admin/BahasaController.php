<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahasa;
use App\Models\Suku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BahasaController extends Controller
{
    public function store(Request $request, Suku $suku): RedirectResponse
    {
        $validated = $request->validate([
            'nama_bahasa' => ['required', 'string', 'max:150'],
        ]);

        $suku->bahasas()->create($validated);

        return back()->with('success', 'Bahasa berhasil ditambahkan.');
    }

    public function destroy(Bahasa $bahasa): RedirectResponse
    {
        $bahasa->delete();

        return back()->with('success', 'Bahasa berhasil dihapus.');
    }
}