<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index()
    {
        $kostums = [
            [
                'nama' => 'Gaun Pesta Elegan',
                'kategori' => 'Formal',
                'harga' => 250000,
                'gambar' => 'https://picsum.photos/400/300?1'
            ],
            [
                'nama' => 'Kimono Jepang',
                'kategori' => 'Traditional',
                'harga' => 300000,
                'gambar' => 'https://picsum.photos/400/300?2'
            ],
            [
                'nama' => 'Kostum Superhero',
                'kategori' => 'Character',
                'harga' => 200000,
                'gambar' => 'https://picsum.photos/400/300?3'
            ],
            [
                'nama' => 'Gaun Pengantin',
                'kategori' => 'Wedding',
                'harga' => 500000,
                'gambar' => 'https://picsum.photos/400/300?4'
            ],
        ];

        return view('katalog.index', compact('kostums'));
    }

    public function show($id)
{
    $kostums = [
        1 => [
            'nama' => 'Gaun Pesta Elegan',
            'kategori' => 'Formal',
            'harga' => 250000,
            'ukuran' => 'M',
            'status' => 'Tersedia',
            'gambar' => 'https://picsum.photos/800/600?1',
            'deskripsi' => 'Gaun pesta mewah dengan detail bordir cantik, cocok untuk acara formal dan pesta malam.'
        ],
        2 => [
            'nama' => 'Kimono Jepang',
            'kategori' => 'Traditional',
            'harga' => 300000,
            'ukuran' => 'L',
            'status' => 'Tersedia',
            'gambar' => 'https://picsum.photos/800/600?2',
            'deskripsi' => 'Kimono tradisional Jepang dengan motif elegan.'
        ],
    ];

    if (!isset($kostums[$id])) {
        abort(404);
    }

    $kostum = $kostums[$id];

    return view('katalog.show', compact('kostum'));
    }
    
}