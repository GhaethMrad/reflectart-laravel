<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|unique:categories,title',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }
}
