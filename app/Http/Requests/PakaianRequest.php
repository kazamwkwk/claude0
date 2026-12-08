<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PakaianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:50'],
            'kategori_id' => ['required', 'integer', 'exists:kategori_pakaian,kategori_pakaian_id'],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'stok' => ['required', 'integer', 'min:0', 'max:100000'],
            'ukuran_id' => ['nullable', 'integer', 'exists:ukuran_pakaian,ukuran_pakaian_id'],
            'kondisi_id' => ['nullable', 'integer', 'exists:kondisi_barang,kondisi_barang_id'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
