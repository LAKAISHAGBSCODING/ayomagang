<?php

namespace App\Http\Requests;

use App\Enums\SistemKerja;
use App\Enums\StatusLowongan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LowonganRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:150'],
            'bidang' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'sistem_kerja' => ['required', Rule::enum(SistemKerja::class)],
            'dibayar' => ['required', 'boolean'],
            'uang_saku' => ['nullable', 'required_if_accepted:dibayar', 'integer', 'between:1,100000000'],
            'durasi_bulan' => ['required', 'integer', 'between:1,12'],
            'kuota' => ['required', 'integer', 'between:1,500'],
            'maks_anggota' => ['required', 'integer', 'between:1,10', 'lte:kuota'],
            'bisa_untuk_kampus' => ['required', 'boolean'],
            'deskripsi' => ['required', 'string', 'min:30', 'max:5000'],
            'persyaratan' => ['required', 'string', 'max:5000'],
            'batas_lamar' => ['required', 'date'],
            'status' => ['required', Rule::enum(StatusLowongan::class)],
        ];
    }

    /**
     * Data siap simpan. Uang saku dikosongkan kalau magangnya tidak dibayar.
     *
     * @return array<string, mixed>
     */
    public function data(): array
    {
        $data = $this->safe()->except('dibayar');
        $data['uang_saku'] = $this->boolean('dibayar') ? $data['uang_saku'] : null;

        return $data;
    }
}
