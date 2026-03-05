<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Katalog;

class KatalogPublicController extends Controller
{
   public function index(Request $request)
{
    $search = $request->search;

    $katalog = Katalog::when($search, function ($query, $search) {
        return $query->where('nama', 'like', '%' . $search . '%')
                     ->orWhere('kategori', 'like', '%' . $search . '%');
    })
    ->latest()
    ->get();

    return view('katalog.index', compact('katalog', 'search'));
}
public function show($id)
{
    $katalog = Katalog::findOrFail($id);
    return view('katalog.show', compact('katalog'));
}
}
