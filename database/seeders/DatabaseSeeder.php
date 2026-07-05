<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Ce seeder est volontairement vide pour le template vierge.
     * Les données d'exemple (si besoin) seront ajoutées dans un seeder séparé.
     */
    public function run(): void
    {
        $this->command->info('✅ Structure de base installée avec succès !');
        $this->command->info('📌 Aucune donnée de démonstration insérée.');
        $this->command->info('👉 Pour ajouter des données de test, créez un seeder dédié.');
    }
}