<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMessageStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(['new', 'replied', 'closed'])],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Please select a status',
            'status.in' => 'Invalid status selected',
        ];
    }
}
