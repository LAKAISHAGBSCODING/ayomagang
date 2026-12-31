<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Models\Instansi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PendaftaranRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'kampus' => ['required', 'string', 'max:150'],
            'jurusan' => ['nullable', 'string', 'max:150'],
            'nim' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            // CV yang sudah pernah diunggah boleh dipakai lagi.
            'cv' => [Rule::requiredIf(! $this->user()->punyaCv()), 'nullable', 'file', 'mimes:pdf', 'max:2048'],
            'motivasi' => ['required', 'string', 'min:30', 'max:3000'],
            'tanggal_mulai' => ['required', 'date', 'after:today'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
            'surat_pengantar' => ['nullable', 'file', 'mimes:pdf', 'max:2048'],

            // Ketua tidak ikut diisi, jadi maksimal teman = maks_anggota - 1.
            'anggota' => ['nullable', 'array', 'max:'.(Instansi::utama()->maks_anggota - 1)],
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
            'anggota.max' => 'Paling banyak '.Instansi::utama()->maks_anggota.' orang per kelompok.',
            'anggota.*.not_in' => 'Email kamu sendiri tidak perlu ditulis.',
            'anggota.*.exists' => 'Email :input belum terdaftar sebagai peserta.',
        ];
    }
}
