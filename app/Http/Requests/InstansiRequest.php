<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InstansiRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:150'],
            'bidang' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'is_pendaftaran_buka' => ['required', 'boolean'],
            'syarat' => ['nullable', 'string', 'max:3000'],
            'maks_anggota' => ['required', 'integer', 'between:1,10'],
            'deskripsi' => ['required', 'string', 'min:30', 'max:3000'],
        ];
    }
}
