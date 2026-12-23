<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'harga' => ['required', 'integer', 'min:0'],
            'kategori' => ['required', 'in:anime,game'],
            'ukuran' => ['required', 'array', 'min:1'],
            'ukuran.*' => ['required', 'string', 'distinct', 'in:S,M,L,XL,XXL'],
            'stok' => ['required', 'integer', 'min:1'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
