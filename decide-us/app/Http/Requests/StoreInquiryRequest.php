<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInquiryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|max:255',
            'phone'      => 'required|string|max:20',
            'event_date' => 'required|date',
            'event_type' => 'required|string|max:100',
            'message'    => 'required|string',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please provide your full name.',
            'email.required' => 'An email address is required so we can reply.',
            'phone.required' => 'Please provide a phone number.',
            'event_date.required' => 'Please let us know the date of your event.',
            'event_type.required' => 'What kind of event are you planning?',
            'message.required' => 'Please provide some details about your inquiry.',
        ];
    }
}
