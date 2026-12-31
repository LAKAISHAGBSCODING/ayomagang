<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AturanAbsenRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'latitude' => ['nullable', 'required_with:longitude', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'required_with:latitude', 'numeric', 'between:-180,180'],
            'radius_meter' => ['required', 'integer', 'between:50,10000'],
            'jam_masuk' => ['required', 'date_format:H:i'],
            'jam_pulang' => ['required', 'date_format:H:i', 'after:jam_masuk'],
            'toleransi_menit' => ['required', 'integer', 'between:0,120'],
            'hari_kerja' => ['required', 'array', 'min:1'],
            'hari_kerja.*' => ['integer', 'between:1,7', 'distinct'],
            'hari_wfh' => ['nullable', 'array'],
            'hari_wfh.*' => ['integer', 'in_array:hari_kerja.*'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['hari_wfh.*.in_array' => 'Hari WFH harus termasuk hari kerja.'];
    }
}
