<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction() && strlen((string) config('app.contoh_password')) < 12) {
            $this->command->error('Isi CONTOH_PASSWORD di .env dulu, minimal 12 karakter. Password bawaan diketahui umum.');

            return;
        }

        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => config('app.contoh_password') ?: 'password',
            'role' => Role::Admin,
        ]);

        $this->call(ContohSeeder::class);
    }
}
