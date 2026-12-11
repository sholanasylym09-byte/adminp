<?php

namespace App\Http\Requests;

use App\Status;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Transition extends FormRequest
{
    public function messages()
    {
        return ['reason.*' => 'Укажите причину от 10 до 2000 символов'];
    }

    public function rules(): array
    {
        return ['expected' => ['required', Rule::enum(Status::class)], 'target' => ['required', Rule::enum(Status::class)], 'reason' => [Rule::requiredIf($this->target === Status::Rejected->value), 'nullable', 'string', 'min:10', 'max:2000']];
    }
}
