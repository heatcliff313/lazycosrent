<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;

class KatalogPublicController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);

        $katalog = Katalog::query()
            ->when($search !== '', function ($query) use ($escapedSearch) {
                $query->where(function ($query) use ($escapedSearch) {
                    $query->where('nama', 'like', '%' . $escapedSearch . '%')
                        ->orWhere('kategori', 'like', '%' . $escapedSearch . '%');
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', compact('katalog', 'search'));
    }

    public function show($id)
    {
        $katalog = Katalog::findOrFail($id);

        return view('katalog.show', compact('katalog'));
    }
}
