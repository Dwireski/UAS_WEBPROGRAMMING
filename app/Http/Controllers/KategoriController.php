<?php

namespace App\Http\Controllers;

use App\Models\KategoriArtikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = KategoriArtikel::withCount('artikels')->latest()->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_artikel,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi',
            'nama_kategori.unique' => 'Kategori sudah ada',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['nama_kategori']);

        KategoriArtikel::create($validated);

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(KategoriArtikel $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriArtikel $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_artikel,nama_kategori,' . $kategori->id,
        ], [
            'nama_kategori.required' => 'Nama kategori harus diisi',
        ]);

        // Generate slug jika nama berubah
        if ($validated['nama_kategori'] != $kategori->nama_kategori) {
            $validated['slug'] = Str::slug($validated['nama_kategori']);
        }

        $kategori->update($validated);

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy(KategoriArtikel $kategori)
    {
        // Cek apakah kategori punya artikel
        if ($kategori->artikels()->count() > 0) {
            return redirect()->route('admin.kategori.index')
                            ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki artikel!');
        }

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
                        ->with('success', 'Kategori berhasil dihapus!');
    }
}