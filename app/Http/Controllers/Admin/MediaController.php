<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Suku;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function store(Request $request, Suku $suku): RedirectResponse
    {
        $request->validate([
            'jenis' => ['required', 'in:foto,video'],
            'file_foto' => ['required_if:jenis,foto', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'url_video' => ['required_if:jenis,video', 'nullable', 'url', 'max:500'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $alamatFile = $request->jenis === 'foto'
            ? $request->file('file_foto')->store('foto_suku', 'public')
            : $request->url_video;

        $suku->media()->create([
            'jenis' => $request->jenis,
            'alamat_file' => $alamatFile,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Media berhasil ditambahkan.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        if ($medium->jenis === 'foto') {
            Storage::disk('public')->delete($medium->alamat_file);
        }

        $medium->delete();

        return back()->with('success', 'Media berhasil dihapus.');
    }
}