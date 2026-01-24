<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVehicleImageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'images' => ['required', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,gif', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Please select at least one image to upload',
            'images.array' => 'Images must be provided as an array',
            'images.max' => 'You can upload a maximum of 10 images at once',
            'images.*.image' => 'All files must be images',
            'images.*.mimes' => 'Images must be in jpeg, jpg, png, or gif format',
            'images.*.max' => 'Each image must be smaller than 10MB',
        ];
    }
}