<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReorderVehicleImagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image_orders' => ['required', 'array'],
            'image_orders.*' => ['integer', 'exists:vehicle_images,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'image_orders.required' => 'Image order data is required',
            'image_orders.array' => 'Image orders must be provided as an array',
            'image_orders.*.integer' => 'All image IDs must be integers',
            'image_orders.*.exists' => 'One or more images do not exist',
        ];
    }
}