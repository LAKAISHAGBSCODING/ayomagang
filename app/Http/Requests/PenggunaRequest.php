<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Enums\StatusMagang;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

/** Dipakai admin untuk menambah dan mengubah akun. */
class PenggunaRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $pengguna = $this->route('pengguna'); // null saat menambah akun baru
        $akunSendiri = $pengguna?->is($this->user()) ?? false;

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna)],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            // Saat mengubah akun, password boleh dikosongkan kalau tidak ingin diganti.
            'password' => [$pengguna ? 'nullable' : 'required', Password::min(8)],
            // Admin tidak bisa mengubah role atau menonaktifkan dirinya sendiri, supaya tidak terkunci.
            'role' => $akunSendiri ? ['exclude'] : ['required', Rule::enum(Role::class)],
            'is_aktif' => $akunSendiri ? ['exclude'] : ['required', 'boolean'],
        ];
    }

    /** @return array<int, callable> */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $pengguna = $this->route('pengguna');

                if ($pengguna === null || ! $this->filled('role') || $this->input('role') === $pengguna->role->value) {
                    return;
                }

                $sedangMagang = $pengguna->magang()->where('status', StatusMagang::Aktif)->exists()
                    || $pengguna->bimbingan()->where('status', StatusMagang::Aktif)->exists();

                if ($sedangMagang) {
                    $validator->errors()->add('role', 'Role tidak bisa diganti karena akun ini masih terhubung ke magang yang aktif.');
                }
            },
        ];
    }
}
