<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use App\Models\Penulis;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class GuestController extends Controller
{
    /**
     * Halaman Beranda (tampilan card besar)
     */
    public function index(Request $request)
    {
        $query = Artikel::where('status', 'publish')
                        ->with(['penulis', 'kategoriArtikel']);

        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_artikel_id', $request->kategori);
        }

        $artikels = $query->latest()->take(5)->get();
        $kategoris = KategoriArtikel::all();

        return view('guest.index', compact('artikels', 'kategoris'));
    }

    /**
     * Halaman Artikel (tampilan grid/list ringkas)
     */
    public function artikel(Request $request)
    {
        $query = Artikel::where('status', 'publish')
                        ->with(['penulis', 'kategoriArtikel']);

        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('kategori_artikel_id', $request->kategori);
        }

        $artikels = $query->latest()->paginate(9);
        $kategoris = KategoriArtikel::all();

        return view('guest.artikel', compact('artikels', 'kategoris'));
    }

    /**
     * Halaman Kategori (tampilan khusus kategori)
     */
    public function kategori($slug)
    {
        $kategori = KategoriArtikel::where('slug', $slug)->firstOrFail();
        
        $artikels = Artikel::where('kategori_artikel_id', $kategori->id)
                          ->where('status', 'publish')
                          ->with(['penulis', 'kategoriArtikel'])
                          ->latest()
                          ->paginate(6);
        
        $kategoris = KategoriArtikel::all();

        return view('guest.kategori', compact('kategori', 'artikels', 'kategoris'));
    }

    /**
     * Halaman Detail Artikel
     */
    public function show($slug)
    {
        $artikel = Artikel::where('slug', $slug)
                          ->where('status', 'publish')
                          ->with(['penulis', 'kategoriArtikel'])
                          ->firstOrFail();

        $kategoris = KategoriArtikel::all();

        $artikelTerkait = Artikel::where('kategori_artikel_id', $artikel->kategori_artikel_id)
                                 ->where('id', '!=', $artikel->id)
                                 ->where('status', 'publish')
                                 ->latest()
                                 ->take(5)
                                 ->get();

        return view('guest.show', compact('artikel', 'kategoris', 'artikelTerkait'));
    }

    /**
     * ⬇️ TAMBAHKAN METHOD INI ⬇️
     * Tampilkan form untuk membuat artikel baru
     */
    public function create()
    {
        $kategoris = KategoriArtikel::all();
        $penulis = Penulis::all();
        
        return view('guest.create', compact('kategoris', 'penulis'));
    }

    /**
     * ⬇️ TAMBAHKAN METHOD INI ⬇️
     * Simpan artikel baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'kategori_artikel_id' => 'required|exists:kategori_artikel,id',
            'penulis_id' => 'required|exists:penulis,id',
            'status' => 'required|in:draft,publish',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul artikel harus diisi',
            'konten.required' => 'Konten artikel harus diisi',
            'kategori_artikel_id.required' => 'Kategori harus dipilih',
            'penulis_id.required' => 'Penulis harus dipilih',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Generate slug dari judul
        $slug = Str::slug($validated['judul']);
        
        // Pastikan slug unik
        $originalSlug = $slug;
        $counter = 1;
        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Handle upload gambar
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('artikel', 'public');
        }

        // Simpan artikel ke database
        Artikel::create([
            'judul' => $validated['judul'],
            'slug' => $slug,
            'konten' => $validated['konten'],
            'gambar' => $gambarPath,
            'penulis_id' => $validated['penulis_id'],
            'kategori_artikel_id' => $validated['kategori_artikel_id'],
            'status' => $validated['status'],
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('guest.artikel')
                        ->with('success', 'Artikel berhasil ditambahkan!');
    }
}