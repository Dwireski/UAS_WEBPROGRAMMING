<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Penulis;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArtikelAdminController extends Controller
{
    public function index()
    {
        $artikels = Artikel::with(['penulis', 'kategoriArtikel'])->latest()->get();
        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        $penulis = Penulis::all();
        $kategoris = KategoriArtikel::all();
        return view('admin.artikel.create', compact('penulis', 'kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis_id' => 'required|exists:penulis,id',
            'kategori_artikel_id' => 'required|exists:kategori_artikel,id',
            'status' => 'required|in:draft,publish',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul artikel harus diisi',
            'konten.required' => 'Konten artikel harus diisi',
            'penulis_id.required' => 'Penulis harus dipilih',
            'kategori_artikel_id.required' => 'Kategori harus dipilih',
            'gambar.image' => 'File harus berupa gambar',
            'gambar.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        // Generate slug
        $slug = Str::slug($validated['judul']);
        $originalSlug = $slug;
        $counter = 1;
        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        $validated['slug'] = $slug;

        // Handle upload gambar
        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create($validated);

        return redirect()->route('admin.artikel.index')
                        ->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function edit(Artikel $artikel)
    {
        $penulis = Penulis::all();
        $kategoris = KategoriArtikel::all();
        return view('admin.artikel.edit', compact('artikel', 'penulis', 'kategoris'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis_id' => 'required|exists:penulis,id',
            'kategori_artikel_id' => 'required|exists:kategori_artikel,id',
            'status' => 'required|in:draft,publish',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update slug jika judul berubah
        if ($validated['judul'] != $artikel->judul) {
            $slug = Str::slug($validated['judul']);
            $originalSlug = $slug;
            $counter = 1;
            while (Artikel::where('slug', $slug)->where('id', '!=', $artikel->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Handle upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($validated);

        return redirect()->route('admin.artikel.index')
                        ->with('success', 'Artikel berhasil diupdate!');
    }

    public function destroy(Artikel $artikel)
    {
        // Hapus gambar jika ada
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')
                        ->with('success', 'Artikel berhasil dihapus!');
    }
}