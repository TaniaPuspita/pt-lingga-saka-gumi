<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGallerySectionTextRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $type = $this->query('type', 'produk');

        if (! in_array($type, ['produk', 'layanan'], true)) {
            $type = 'produk';
        }

        return $type === 'produk'
            ? [
                'products_title' => ['required', 'string', 'max:150'],
                'products_description' => ['required', 'string', 'max:2000'],
            ]
            : [
                'services_title' => ['required', 'string', 'max:150'],
                'services_description' => ['required', 'string', 'max:2000'],
            ];
    }
}