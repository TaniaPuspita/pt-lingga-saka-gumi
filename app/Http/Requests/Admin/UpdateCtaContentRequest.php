<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCtaContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'heading' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:1000'],
            'button_label' => ['required', 'string', 'max:100'],
        ];
    }
}