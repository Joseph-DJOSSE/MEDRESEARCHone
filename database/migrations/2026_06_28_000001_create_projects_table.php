<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('project_key')->unique();
            $table->enum('status', ['actif', 'archivé', 'terminé'])->default('actif');
            $table->string('color')->default('#0d6efd');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Configuration des champs de base
            $table->boolean('show_nom')->default(true);
            $table->boolean('show_prenom')->default(true);
            $table->boolean('show_age')->default(true);
            $table->boolean('show_sexe')->default(true);
            $table->boolean('show_telephone')->default(true);
            $table->boolean('show_email')->default(true);
            $table->boolean('show_adresse')->default(true);
            $table->boolean('show_birth_date')->default(true);
            $table->boolean('show_diagnostic')->default(true);
            $table->boolean('show_traitement')->default(true);
            $table->boolean('show_observation')->default(true);
            
            // Champs obligatoires
            $table->boolean('required_telephone')->default(false);
            $table->boolean('required_email')->default(false);
            $table->boolean('required_adresse')->default(false);
            $table->boolean('required_birth_date')->default(false);
            $table->boolean('required_diagnostic')->default(false);
            $table->boolean('required_traitement')->default(false);
            $table->boolean('required_observation')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};