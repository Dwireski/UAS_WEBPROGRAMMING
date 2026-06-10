<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $penulis = Penulis::latest()->get();
        return view('admin.penulis.index', compact('penulis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.penulis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:penulis,email',
            'bio' => 'nullable|string',
        ], [
            'nama.required' => 'Nama penulis harus diisi',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah digunakan',
        ]);

        Penulis::create($validated);

        return redirect()->route('admin.penulis.index')
                        ->with('success', 'Penulis berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Penulis $penulis)
    {
        return view('admin.penulis.edit', compact('penulis'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penulis $penulis)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:penulis,email,' . $penulis->id,
            'bio' => 'nullable|string',
        ], [
            'nama.required' => 'Nama penulis harus diisi',
            'email.required' => 'Email harus diisi',
        ]);

        $penulis->update($validated);

        return redirect()->route('admin.penulis.index')
                        ->with('success', 'Penulis berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penulis $penulis)
    {
        // Cek apakah penulis punya artikel
        if ($penulis->artikels()->count() > 0) {
            return redirect()->route('admin.penulis.index')
                            ->with('error', 'Penulis tidak bisa dihapus karena masih memiliki artikel!');
        }

        $penulis->delete();

        return redirect()->route('admin.penulis.index')
                        ->with('success', 'Penulis berhasil dihapus!');
    }
}