<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteMessagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() != null;
    }

    public function rules(): array
    {
        return [
            'message_ids' => 'required|array|min:1',
            'message_ids.*' => 'integer|exists:messages,id',
        ];
    }
}
