<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('field_name');
            $table->enum('field_type', [
                'text', 'number', 'date', 'select', 
                'checkbox_multiple', 'checkbox_yesno', 
                'textarea', 'email', 'phone'
            ]);
            $table->text('field_options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->integer('field_order')->default(0);
            $table->string('placeholder')->nullable();
            $table->string('help_text')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_fields');
    }
};