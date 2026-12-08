<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'username' => ['required', 'string', 'alpha_dash', 'max:50', 'unique:user,user_username'],
            'fullname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:50', 'unique:user,user_email'],
            'nohp' => ['required', 'digits_between:10,13'],
            'alamat' => ['required', 'string', 'max:200'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ];
    }
}
