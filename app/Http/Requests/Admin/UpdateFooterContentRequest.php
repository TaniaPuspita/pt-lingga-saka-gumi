<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFooterContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'logo_alt' => ['nullable', 'required_with:logo', 'string', 'max:180'],

            'company_description' => ['required', 'string', 'max:1000'],
            'navigation_heading' => ['required', 'string', 'max:100'],
            'contact_heading' => ['required', 'string', 'max:100'],
            'contact_phone_label' => ['required', 'string', 'max:100'],
            'contact_email_label' => ['required', 'string', 'max:100'],
            'action_heading' => ['required', 'string', 'max:100'],
            'action_description' => ['required', 'string', 'max:1000'],
            'action_button_label' => ['required', 'string', 'max:100'],
            'copyright_text' => ['required', 'string', 'max:180'],
        ];
    }
}