<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1900', 'max:'.date('Y')],
            'mileage' => ['required', 'integer', 'min:0'],
            'fuel_type' => ['required', 'string', Rule::in(['petrol', 'diesel', 'electric', 'hybrid', 'lpg'])],
            'transmission' => ['required', 'string', Rule::in(['manual', 'automatic', 'semi-automatic'])],
            'color' => ['required', 'string', 'max:50'],
            'doors' => ['required', 'integer', 'min:2', 'max:5'],
            'seats' => ['required', 'integer', 'min:2', 'max:9'],
            'price' => ['required', 'numeric', 'min:0'],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,gif', 'max:10240'],
        ];
    }

    public function messages(): array
    {
        return [
            'images.required' => 'Please upload at least one image',
            'images.min' => 'Please upload at least one image',
            'images.max' => 'You can upload a maximum of 10 images',
            'images.*.image' => 'All files must be images',
            'images.*.mimes' => 'Images must be jpeg, jpg, png, or gif format',
            'images.*.max' => 'Each image must be smaller than 10MB',
        ];
    }
}
