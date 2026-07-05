<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer l'administrateur principal
        User::updateOrCreate(
            ['email' => 'admin@admin.com'], // Cherche par email
            [
                'name' => 'Administrateur Principal',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Administrateur principal créé avec succès !');
        $this->command->info('📧 Email : admin@admin.com');
        $this->command->info('🔑 Mot de passe : password');
    }
}