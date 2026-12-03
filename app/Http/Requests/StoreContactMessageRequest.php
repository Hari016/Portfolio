<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'subject' => ['required', 'string', 'min:3', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'contact_hp_token' => ['nullable', 'string', 'max:0'], // Honeypot must stay empty
        ];
    }

    public function messages(): array
    {
        return [
            'contact_hp_token.max' => 'Spam protection triggered.',
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please provide a valid email address.',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please enter your message.',
        ];
    }
}
