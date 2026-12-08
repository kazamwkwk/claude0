<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->user()->user_id;

        return [
            'username' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('user', 'user_username')->ignore($id, 'user_id')],
            'fullname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:50', Rule::unique('user', 'user_email')->ignore($id, 'user_id')],
            'nohp' => ['required', 'digits_between:10,13'],
            'alamat' => ['required', 'string', 'max:200'],
        ];
    }
}
