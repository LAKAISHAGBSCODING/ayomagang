<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/** Admin tidak bisa mendaftar lewat web, jadi dibuat dari terminal. */
class BuatAdmin extends Command
{
    protected $signature = 'admin:buat';

    protected $description = 'Buat akun admin';

    public function handle(): int
    {
        $data = [
            'name' => $this->ask('Nama'),
            'email' => $this->ask('Email'),
            'password' => $this->secret('Password (minimal 10 karakter, tidak terlihat saat diketik)'),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $pesan) {
                $this->error($pesan);
            }

            return self::FAILURE;
        }

        User::create([...$data, 'role' => Role::Admin]);
        $this->info('Akun admin dibuat.');

        return self::SUCCESS;
    }
}
