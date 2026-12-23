<?php

namespace App\Http\Requests;

use App\Models\Katalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $katalog = $this->route('katalog');
        $sizes = $katalog instanceof Katalog && is_array($katalog->ukuran)
            ? $katalog->ukuran
            : [];

        $sizeRules = ['nullable', 'string', 'max:10'];
        if ($sizes !== []) {
            $sizeRules = ['required', 'string', Rule::in($sizes)];
        }

        return [
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'ukuran' => $sizeRules,
            'bukti_pembayaran' => ['required', 'file', 'mimes:png,jpg,jpeg,pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama dengan atau setelah tanggal mulai.',
            'ukuran.required' => 'Ukuran kostum wajib dipilih.',
            'ukuran.in' => 'Ukuran kostum yang dipilih tidak tersedia.',
            'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berupa gambar JPG/PNG atau PDF.',
        ];
    }
}
