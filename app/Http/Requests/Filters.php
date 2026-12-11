<?php

namespace App\Http\Requests;

use App\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Filters extends FormRequest
{
    protected $redirect = '/adverts';

    public function rules(): array
    {
        return ['status' => 'nullable|array', 'status.*' => [Rule::enum(Status::class)], 'category' => 'nullable|integer', 'price_from' => 'nullable|numeric|min:0', 'price_to' => 'nullable|numeric|min:0', 'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d', 'paid' => 'nullable|boolean', 'q' => 'nullable|string|max:255', 'sort' => 'nullable|in:price,views,created_at', 'direction' => 'nullable|in:asc,desc'];
    }
}
