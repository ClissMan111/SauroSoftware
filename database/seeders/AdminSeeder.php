<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saurosoftware.com'],
            [
                'name'     => 'Administrador',
                'email'    => 'admin@saurosoftware.com',
                'password' => Hash::make('Admin@2025!'),  // ← CAMBIA ESTA CONTRASEÑA
                'is_admin' => true,
            ]
        );

        $this->command->info('Admin creado: admin@saurosoftware.com / Admin@2025!');
    }
}
