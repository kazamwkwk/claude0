<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'metode_pembayaran_id' => [
                'required',
                Rule::exists('metode_pembayaran', 'metode_pembayaran_id')
                    ->where('metode_pembayaran_user_id', $this->user()->user_id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'metode_pembayaran_id.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'metode_pembayaran_id.exists' => 'Metode pembayaran tidak valid.',
        ];
    }
}
