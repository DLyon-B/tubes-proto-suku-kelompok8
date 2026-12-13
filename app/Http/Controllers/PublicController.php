<?php

namespace App\Http\Controllers;

use App\Models\Suku;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $sukus = Suku::with(['bahasas', 'budayas', 'media'])
            ->orderBy('nama_suku')
            ->get();

        return view('public.index', compact('sukus'));
    }

    public function show(Suku $suku): View
    {
        $suku->load(['bahasas', 'budayas', 'media', 'referensis']);

        return view('public.show', compact('suku'));
    }
}