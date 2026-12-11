<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryForm extends FormRequest
{
    public function messages()
    {
        return ['name.unique' => 'Название уже занято в этой группе', 'parent_id.*' => 'Выберите корень. Перенос категории с детьми запрещён.'];
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return ['name' => ['required', 'string', 'max:180', Rule::unique('categories', 'name')->where('parent_id', is_scalar($this->parent_id) ? $this->parent_id : null)->ignore($category?->id)], 'parent_id' => ['bail', 'nullable', 'integer', Rule::exists('categories', 'id')->whereNull('parent_id'), Rule::notIn([$category?->id]), Rule::prohibitedIf(fn () => $category && $category->children()->exists())]];
    }
}
