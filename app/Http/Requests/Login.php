<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Login extends FormRequest
{
    const ERROR = 'Неверный логин или пароль';

    public function messages()
    {
        return ['*' => self::ERROR];
    }

    public function rules(): array
    {
        return ['login' => 'required|string|max:255', 'password' => 'required|string'];
    }
}
