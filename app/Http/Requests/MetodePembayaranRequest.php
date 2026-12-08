<?php

namespace App\Http\Requests;

use App\Models\MetodePembayaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MetodePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis' => ['required', Rule::in(MetodePembayaran::JENIS)],
            'nomor' => ['required_unless:jenis,COD', 'nullable', 'regex:/^[0-9]+$/', 'max:50'],
        ];
    }
}
