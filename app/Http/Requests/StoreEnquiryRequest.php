<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'town' => ['required', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:50'],
            'contact_method' => ['required', 'in:email,phone'],
            'message' => ['required', 'string', 'min:20', 'max:2000'],
            'website' => ['nullable', 'string', 'max:0'],
           
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter your name.',
            'name.max' => 'Keep your name under 100 characters.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Enter a valid email address.',
            'message.required' => 'Tell us about your project.',
            'message.min' => 'Describe your project in at least 20 characters.',
            'message.max' => 'Keep your message under 2000 characters.',
            'contact_method.in' => 'Choose how we should reply.',
            'town.required' => 'Tell us your town or county.',
            'town.max' => 'Keep the town or county under 100 characters.',
            'website.max' => 'This field must be left empty.',
        ];
    }
}