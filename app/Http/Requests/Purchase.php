<?php

namespace App\Http\Requests;

use App\Tariff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Purchase extends FormRequest
{
    public function rules(): array
    {
        return ['type' => ['required', Rule::enum(Tariff::class)]];
    }
}
