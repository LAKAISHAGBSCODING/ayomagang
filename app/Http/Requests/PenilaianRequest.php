<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PenilaianRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'kedisiplinan' => ['required', 'integer', 'between:0,100'],
            'kerja_sama' => ['required', 'integer', 'between:0,100'],
            'komunikasi' => ['required', 'integer', 'between:0,100'],
            'inisiatif' => ['required', 'integer', 'between:0,100'],
            'kemampuan_teknis' => ['required', 'integer', 'between:0,100'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
