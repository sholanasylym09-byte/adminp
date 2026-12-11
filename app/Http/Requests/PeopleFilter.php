<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PeopleFilter extends FormRequest
{
    protected $redirect = '/users';

    public function rules(): array
    {
        return ['q' => 'nullable|string|max:255', 'direction' => 'nullable|in:asc,desc'];
    }
}
