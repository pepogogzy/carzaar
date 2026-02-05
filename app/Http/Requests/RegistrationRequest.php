<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        Log::info('RegistrationRequest prepareForValidation', [
            'account_type' => $this->account_type,
            'email' => $this->email,
            'all_input' => $this->all(),
        ]);

        // Remove seller_type from request if account_type is buyer
        if ($this->account_type === 'buyer') {
            $this->request->remove('seller_type');
        }
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => ['required', Rule::in(['buyer', 'seller', 'admin'])],
            'seller_type' => ['required_if:account_type,seller', Rule::in(['individual', 'company'])],
            'phone' => ['required_if:account_type,seller', 'string', 'max:20'],
        ];

        // Add company profile validation if seller_type is company
        if ($this->account_type === 'seller' && $this->seller_type === 'company') {
            $rules['address'] = ['required', 'string', 'max:500'];
            $rules['city'] = ['required', 'string', 'max:100'];
            $rules['postal_code'] = ['required', 'string', 'max:20'];
            $rules['website'] = ['nullable', 'url', 'max:255'];
            $rules['logo'] = ['nullable', 'file', 'image', 'max:2048']; // Max 2MB
        }

        return $rules;
    }

    public function messages(): array
    {
        $messages = [
            'name.required' => 'Please enter your name',
            'name.max' => 'Name cannot exceed 255 characters',
            'email.required' => 'Please enter your email address',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email address is already registered',
            'password.required' => 'Please enter a password',
            'password.confirmed' => 'Password confirmation does not match',
            'account_type.required' => 'Please select an account type',
            'account_type.in' => 'Invalid account type selected',
            'seller_type.required_if' => 'Please select a seller type',
            'seller_type.in' => 'Invalid seller type selected',
            'phone.max' => 'Phone number cannot exceed 20 characters',
        ];

        // Add company profile validation messages
        if ($this->account_type === 'seller' && $this->seller_type === 'company') {
            $messages['address.required'] = 'Please enter your company address';
            $messages['address.max'] = 'Address cannot exceed 500 characters';
            $messages['city.required'] = 'Please enter your city';
            $messages['city.max'] = 'City name cannot exceed 100 characters';
            $messages['postal_code.required'] = 'Please enter your postal code';
            $messages['postal_code.max'] = 'Postal code cannot exceed 20 characters';
            $messages['website.url'] = 'Please enter a valid website URL';
            $messages['website.max'] = 'Website URL cannot exceed 255 characters';
            $messages['logo.image'] = 'Logo must be an image file';
            $messages['logo.max'] = 'Logo file size cannot exceed 2MB';
        }

        return $messages;
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Log::error('RegistrationRequest validation failed', [
            'errors' => $validator->errors()->all(),
            'input' => $this->all(),
        ]);

        parent::failedValidation($validator);
    }
}
