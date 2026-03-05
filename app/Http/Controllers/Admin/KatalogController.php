<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
      $katalog = Katalog::latest()->get();

    return view('admin.katalog.index', [
        'katalog' => $katalog
    ]);
    }

    public function create()
    {
        return view('admin.katalog.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'harga' => 'required|integer',
            'kategori' => 'required|in:anime,game',
            'ukuran' => 'required|array',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('katalog', 'public');
        }

        Katalog::create($data);

        return redirect()->route('admin.katalog.index')
            ->with('success','Katalog berhasil ditambahkan');
    }

    public function edit(Katalog $katalog)
    {
        return view('admin.katalog.edit', compact('katalog'));
    }

    public function update(Request $request, Katalog $katalog)
    {
        $data = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'nullable',
            'harga' => 'required|integer',
            'kategori' => 'required|in:anime,game',
            'ukuran' => 'required|array',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('katalog', 'public');
        }

        $katalog->update($data);

        return redirect()->route('katalog.index')
            ->with('success','Katalog berhasil diupdate');
    }

    public function destroy(Katalog $katalog)
    {
        $katalog->delete();
        return back()->with('success','Katalog berhasil dihapus');
    }
}
