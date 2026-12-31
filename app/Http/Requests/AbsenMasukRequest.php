<?php

namespace App\Http\Requests;

use App\Enums\TipeAbsen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AbsenMasukRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'tipe' => ['required', Rule::enum(TipeAbsen::class)],
            'foto' => ['nullable', 'required_if:tipe,wfo,wfh', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'latitude' => ['nullable', 'required_if:tipe,wfo', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_if:tipe,wfo', 'numeric', 'between:-180,180'],
            'keterangan' => ['nullable', 'required_if:tipe,wfh,izin,sakit', 'string', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'foto.required_if' => 'Ambil foto dulu sebelum absen.',
            'latitude.required_if' => 'Lokasi belum terbaca. Izinkan akses lokasi, lalu coba lagi.',
            'longitude.required_if' => 'Lokasi belum terbaca. Izinkan akses lokasi, lalu coba lagi.',
            'keterangan.required_if' => 'Keterangan wajib diisi.',
        ];
    }
}
