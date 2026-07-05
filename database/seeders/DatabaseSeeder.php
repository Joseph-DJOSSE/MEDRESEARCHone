<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Patient;
use App\Models\ProjectField;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🔄 Mise à jour de la base de données...');

        // ============================================================
        // METTRE À JOUR L'ADMIN (SANS SUPPRIMER LES AUTRES UTILISATEURS)
        // ============================================================
        $admin = User::updateOrCreate(
            ['email' => 'djossejomarie100@gmail.com'],
            [
                'name' => 'Joseph Marie DJOSSE',
                'password' => Hash::make('sansdieurien'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ Admin mis à jour : djossejomarie100@gmail.com / sansdieurien');

        // ============================================================
        // CRÉER UN CHERCHEUR EXEMPLE (SI AUCUN AUTRE UTILISATEUR EXISTE)
        // ============================================================
        if (User::where('role', 'researcher')->count() === 0) {
            $researcher = User::create([
                'name' => 'Dr Jean Dupont',
                'email' => 'jean.dupont@hopital.fr',
                'password' => Hash::make('password'),
                'role' => 'researcher',
                'is_active' => true,
            ]);
            $this->command->info('✅ Chercheur créé : jean.dupont@hopital.fr / password');
        } else {
            $this->command->info('ℹ️ Des chercheurs existent déjà. Aucun nouveau chercheur créé.');
        }

        // ============================================================
        // CRÉER DES PROJETS EXEMPLES (UNIQUEMENT SI AUCUN PROJET N'EXISTE)
        // ============================================================
        if (Project::count() === 0) {
            $this->createExampleProjects();
            $this->command->info('✅ Projets exemples créés.');
        } else {
            $this->command->info('ℹ️ Des projets existent déjà. Aucun nouveau projet créé.');
        }

        $this->command->info('✅ Base de données mise à jour avec succès !');
        $this->command->info('📧 Admin : djossejomarie100@gmail.com / sansdieurien');
        $this->command->info('🚀 MEDRESEARCH prête à l\'emploi !');
    }

    private function createExampleProjects()
    {
        // Récupérer un chercheur existant ou en créer un
        $researcher = User::where('role', 'researcher')->first();
        if (!$researcher) {
            $researcher = User::create([
                'name' => 'Dr Jean Dupont',
                'email' => 'jean.dupont@hopital.fr',
                'password' => Hash::make('password'),
                'role' => 'researcher',
                'is_active' => true,
            ]);
        }

        // Projet 1
        $project1 = Project::create([
            'name' => 'Étude sur l\'Hypertension',
            'description' => 'Étude clinique longitudinale sur les patients hypertendus.',
            'project_key' => Project::generateProjectKey(),
            'status' => 'actif',
            'color' => '#0d6efd',
            'user_id' => $researcher->id,
        ]);

        $fields1 = [
            ['field_name' => 'Poids (kg)', 'field_type' => 'number', 'is_required' => true, 'field_order' => 1, 'placeholder' => 'Entrer le poids en kg', 'help_text' => 'Poids du patient en kilogrammes'],
            ['field_name' => 'Taille (cm)', 'field_type' => 'number', 'is_required' => true, 'field_order' => 2, 'placeholder' => 'Entrer la taille en cm', 'help_text' => 'Taille du patient en centimètres'],
            ['field_name' => 'Groupe sanguin', 'field_type' => 'select', 'field_options' => json_encode(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']), 'is_required' => true, 'field_order' => 3],
            ['field_name' => 'Fumeur', 'field_type' => 'checkbox_yesno', 'is_required' => false, 'field_order' => 4],
            ['field_name' => 'Antécédents familiaux', 'field_type' => 'multiselect', 'field_options' => json_encode(['Diabète', 'Hypertension', 'Cardiopathie', 'AVC', 'Cancer']), 'is_required' => false, 'field_order' => 5],
        ];

        foreach ($fields1 as $field) {
            $project1->fields()->create($field);
        }

        // Patients
        $patients1 = [
            ['nom' => 'Dupont', 'prenom' => 'Marie', 'age' => 45, 'sexe' => 'Femme', 'telephone' => '0612345678', 'email' => 'marie.dupont@email.com', 'adresse' => '12 rue de Paris, 75000 Paris', 'diagnostic' => 'Hypertension artérielle', 'traitement' => 'Bêta-bloquants, régime sans sel', 'observation' => 'Suivi régulier tous les 3 mois', 'birth_date' => '1979-03-15'],
            ['nom' => 'Martin', 'prenom' => 'Jean', 'age' => 58, 'sexe' => 'Homme', 'telephone' => '0698765432', 'email' => 'jean.martin@email.com', 'adresse' => '8 avenue de la République, 69000 Lyon', 'diagnostic' => 'Diabète de type 2', 'traitement' => 'Metformine, insuline', 'observation' => 'Patient suivi depuis 3 ans', 'birth_date' => '1966-08-22'],
            ['nom' => 'Bernard', 'prenom' => 'Sophie', 'age' => 32, 'sexe' => 'Femme', 'telephone' => '0678912345', 'email' => 'sophie.bernard@email.com', 'adresse' => '15 rue de la Paix, 59000 Lille', 'diagnostic' => 'Migraine chronique', 'traitement' => 'Traitement préventif par triptans', 'observation' => 'Fréquence: 2 crises par mois', 'birth_date' => '1992-11-08'],
            ['nom' => 'Petit', 'prenom' => 'Thomas', 'age' => 67, 'sexe' => 'Homme', 'telephone' => '0654321876', 'email' => 'thomas.petit@email.com', 'adresse' => '3 rue du Général de Gaulle, 33000 Bordeaux', 'diagnostic' => 'Insuffisance cardiaque', 'traitement' => 'Diurétiques, IEC, bêta-bloquants', 'observation' => 'Hospitalisation récente', 'birth_date' => '1957-04-12'],
        ];

        foreach ($patients1 as $data) {
            $patient = Patient::create([
                'patient_number' => Patient::generatePatientNumber(),
                'project_id' => $project1->id,
                'user_id' => $researcher->id,
                ...$data
            ]);

            $poids = $project1->fields()->where('field_name', 'Poids (kg)')->first();
            $taille = $project1->fields()->where('field_name', 'Taille (cm)')->first();
            $groupe = $project1->fields()->where('field_name', 'Groupe sanguin')->first();
            $fumeur = $project1->fields()->where('field_name', 'Fumeur')->first();
            $antecedents = $project1->fields()->where('field_name', 'Antécédents familiaux')->first();

            if ($poids) $patient->fieldValues()->create(['project_field_id' => $poids->id, 'field_value' => rand(50, 120)]);
            if ($taille) $patient->fieldValues()->create(['project_field_id' => $taille->id, 'field_value' => rand(150, 190)]);
            if ($groupe) $patient->fieldValues()->create(['project_field_id' => $groupe->id, 'field_value' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'][array_rand(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])]]);
            if ($fumeur) $patient->fieldValues()->create(['project_field_id' => $fumeur->id, 'field_value' => rand(0, 1)]);
            if ($antecedents) $patient->fieldValues()->create(['project_field_id' => $antecedents->id, 'field_value' => json_encode(['Diabète', 'Hypertension'])]);
        }

        // Projet 2
        $project2 = Project::create([
            'name' => 'Recherche sur les Maladies Cardiovasculaires',
            'description' => 'Étude prospective sur les facteurs de risque cardiovasculaire.',
            'project_key' => Project::generateProjectKey(),
            'status' => 'actif',
            'color' => '#28a745',
            'user_id' => $researcher->id,
        ]);

        $fields2 = [
            ['field_name' => 'IMC', 'field_type' => 'number', 'is_required' => true, 'field_order' => 1, 'placeholder' => 'Entrer l\'IMC', 'help_text' => 'Indice de Masse Corporelle en kg/m²'],
            ['field_name' => 'Cholestérol LDL (g/L)', 'field_type' => 'number', 'is_required' => true, 'field_order' => 2, 'placeholder' => 'Entrer le taux de LDL', 'help_text' => 'Taux de cholestérol LDL en g/L'],
            ['field_name' => 'Activité physique régulière', 'field_type' => 'checkbox_yesno', 'is_required' => true, 'field_order' => 3],
            ['field_name' => 'Symptômes', 'field_type' => 'multiselect', 'field_options' => json_encode(['Douleur thoracique', 'Essoufflement', 'Palpitations', 'Fatigue', 'Vertiges']), 'is_required' => false, 'field_order' => 4],
        ];

        foreach ($fields2 as $field) {
            $project2->fields()->create($field);
        }
    }
}