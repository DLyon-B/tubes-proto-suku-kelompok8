<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSukuRequest;
use App\Http\Requests\UpdateSukuRequest;
use App\Models\Suku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SukuController extends Controller
{
    public function index(): View
    {
        $sukus = Suku::withCount(['bahasas', 'budayas', 'media', 'referensis'])
            ->latest()
            ->get();

        return view('admin.sukus.index', compact('sukus'));
    }

    public function create(): View
    {
        return view('admin.sukus.create');
    }

    public function store(StoreSukuRequest $request): RedirectResponse
    {
        $suku = Suku::create($request->validated());

        return redirect()
            ->route('admin.sukus.show', $suku)
            ->with('success', 'Suku baru berhasil ditambahkan. Lanjutkan dengan mengisi bahasa, budaya, media, dan referensi.');
    }

    public function show(Suku $suku): View
    {
        $suku->load(['bahasas', 'budayas', 'media', 'referensis']);

        return view('admin.sukus.show', compact('suku'));
    }

    public function edit(Suku $suku): View
    {
        return view('admin.sukus.edit', compact('suku'));
    }

    public function update(UpdateSukuRequest $request, Suku $suku): RedirectResponse
    {
        $suku->update($request->validated());

        return redirect()
            ->route('admin.sukus.show', $suku)
            ->with('success', 'Data suku berhasil diperbarui.');
    }

    public function destroy(Suku $suku): RedirectResponse
    {
        foreach ($suku->media as $item) {
            if ($item->jenis === 'foto') {
                Storage::disk('public')->delete($item->alamat_file);
            }
        }

        $suku->delete();

        return redirect()
            ->route('admin.sukus.index')
            ->with('success', 'Data suku berhasil dihapus.');
    }
}