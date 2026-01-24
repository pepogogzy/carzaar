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
            'all_input' => $this->all()
        ]);

        // Remove seller_type from request if account_type is buyer
        if ($this->account_type === 'buyer') {
            $this->request->remove('seller_type');
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'account_type' => ['required', Rule::in(['buyer', 'seller', 'admin'])],
            'seller_type' => ['required_if:account_type,seller', Rule::in(['individual', 'company'])],
            'phone' => ['required_if:account_type,seller', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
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
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Log::error('RegistrationRequest validation failed', [
            'errors' => $validator->errors()->all(),
            'input' => $this->all()
        ]);

        parent::failedValidation($validator);
    }
}
