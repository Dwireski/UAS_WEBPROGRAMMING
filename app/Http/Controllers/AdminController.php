<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Penulis;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function index()
    {
        $totalArtikel = Artikel::count();
        $artikelPublish = Artikel::where('status', 'publish')->count();
        $artikelDraft = Artikel::where('status', 'draft')->count();
        $totalPenulis = Penulis::count();
        $totalKategori = KategoriArtikel::count();
        
        $artikelTerbaru = Artikel::with(['penulis', 'kategoriArtikel'])
                                 ->latest()
                                 ->take(5)
                                 ->get();

        return view('admin.dashboard', compact(
            'totalArtikel',
            'artikelPublish',
            'artikelDraft',
            'totalPenulis',
            'totalKategori',
            'artikelTerbaru'
        ));
    }
}