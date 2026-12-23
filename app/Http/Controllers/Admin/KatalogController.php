<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KatalogRequest;
use App\Models\Katalog;
use Illuminate\Support\Facades\Storage;

class KatalogController extends Controller
{
    public function index()
    {
        $katalog = Katalog::latest()->paginate(15);

        return view('admin.katalog.index', [
            'katalog' => $katalog,
        ]);
    }

    public function create()
    {
        return view('admin.katalog.create');
    }

    public function store(KatalogRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('katalog', 'public');
        }

        Katalog::create($data);

        return redirect()->route('admin.katalog.index')
            ->with('success', 'Katalog berhasil ditambahkan');
    }

    public function edit(Katalog $katalog)
    {
        return view('admin.katalog.edit', compact('katalog'));
    }

    public function update(KatalogRequest $request, Katalog $katalog)
    {
        $oldImage = $katalog->gambar;
        $data = $request->validated();
        $newImage = null;

        if ($request->hasFile('gambar')) {
            $newImage = $request->file('gambar')->store('katalog', 'public');
            $data['gambar'] = $newImage;
        }

        $katalog->update($data);

        if ($newImage && $oldImage && $oldImage !== $newImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.katalog.index')
            ->with('success', 'Katalog berhasil diupdate');
    }

    public function destroy(Katalog $katalog)
    {
        // Keep the image when active booking history still references this katalog.
        if ($katalog->bookings()->doesntExist() && $katalog->gambar) {
            Storage::disk('public')->delete($katalog->gambar);
        }

        $katalog->delete();

        return back()->with('success', 'Katalog berhasil dihapus');
    }
}
