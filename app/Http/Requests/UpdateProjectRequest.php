<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    public function rules(): array
    {
        $projectId = $this->route('project') ? $this->route('project')->id : null;

        return [
            'title' => 'required|string|max:255|unique:projects,title,' . $projectId,
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }
}
