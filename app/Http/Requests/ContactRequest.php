<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reason' => ['required', Rule::in(['report_seller', 'report_listing', 'promote_listing', 'other', 'marketing'])],
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'seller_id' => ['nullable', 'exists:users,id,account_type,seller'],
            'subject' => ['nullable', 'required_if:reason,other', 'string', 'max:255'],
            'company_name' => ['nullable', 'required_if:reason,marketing', 'string', 'max:255'],
            'partnership_type' => ['nullable', 'required_if:reason,marketing', Rule::in(['advertising', 'partnership', 'affiliate', 'sponsorship'])],
            'user_id' => ['nullable', 'exists:users,id'],
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => ['required', 'email', 'max:255'],
            'user_phone' => ['nullable', 'string', 'max:20'],
            'message' => ['required', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Please select a reason for contacting us.',
            'reason.in' => 'Please select a valid reason.',
            'subject.required_if' => 'Subject is required for "Other" reasons.',
            'company_name.required_if' => 'Company name is required for marketing inquiries.',
            'partnership_type.required_if' => 'Please select a partnership type.',
            'partnership_type.in' => 'Invalid partnership type selected.',
            'user_name.required' => 'Your name is required.',
            'user_email.required' => 'Your email address is required.',
            'user_email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please enter your message.',
        ];
    }
}
