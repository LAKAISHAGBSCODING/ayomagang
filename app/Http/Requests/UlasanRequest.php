<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UlasanRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'isi' => ['required', 'string', 'min:20', 'max:2000'],
            'is_anonim' => ['nullable', 'boolean'],
        ];
    }
}
