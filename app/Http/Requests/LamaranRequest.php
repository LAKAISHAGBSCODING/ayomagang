<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LamaranRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'motivasi' => ['required', 'string', 'min:50', 'max:3000'],
            'tanggal_mulai' => ['required', 'date', 'after:today'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'surat_pengantar' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],

            // Ketua tidak ikut diisi, jadi maksimal teman = maks_anggota - 1.
            'anggota' => ['nullable', 'array', 'max:'.($this->route('lowongan')->maks_anggota - 1)],
            'anggota.*' => [
                'required',
                'email',
                'distinct:ignore_case',
                Rule::notIn([$this->user()->email]),
                Rule::exists('users', 'email')->where('role', Role::Peserta->value)->where('is_aktif', true),
            ],
        ];
    }

    /** Buang kolom email teman yang dikosongkan. */
    protected function prepareForValidation(): void
    {
        $this->merge(['anggota' => array_values(array_filter((array) $this->input('anggota')))]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'anggota.max' => 'Lowongan ini menerima paling banyak '.$this->route('lowongan')->maks_anggota.' orang per kelompok.',
            'anggota.*.not_in' => 'Email kamu sendiri tidak perlu ditulis.',
            'anggota.*.exists' => 'Email :input belum terdaftar sebagai peserta.',
        ];
    }
}
