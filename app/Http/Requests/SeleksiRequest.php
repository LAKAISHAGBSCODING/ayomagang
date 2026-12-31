<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Enums\StatusPendaftaran;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SeleksiRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(StatusPendaftaran::class)->except(StatusPendaftaran::Dibatalkan)],
            'catatan' => ['nullable', 'required_if:status,ditolak', 'string', 'max:500'],
            'wawancara_pada' => ['nullable', 'required_if:status,wawancara', 'date', 'after:now'],
            'wawancara_tempat' => ['nullable', 'required_if:status,wawancara', 'string', 'max:255'],
            // Yang ditugaskan harus pembimbing dan akunnya aktif.
            'pembimbing_id' => [
                'nullable',
                'required_if:status,diterima',
                Rule::exists('users', 'id')
                    ->where('role', Role::Pembimbing->value)
                    ->where('is_aktif', true),
            ],
        ];
    }
}
