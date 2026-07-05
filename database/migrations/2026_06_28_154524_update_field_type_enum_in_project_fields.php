<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $table = 'project_fields';
        $column = 'field_type';

        $enumValues = [
            'text',
            'number',
            'date',
            'select',
            'checkbox_multiple',
            'checkbox_yesno',
            'textarea',
            'email',
            'phone',
            'multiselect'
        ];

        $enumString = "'" . implode("','", $enumValues) . "'";

        DB::statement("ALTER TABLE `$table` MODIFY `$column` ENUM($enumString) NOT NULL");
    }

    public function down(): void
    {
        $table = 'project_fields';
        $column = 'field_type';

        $oldValues = [
            'text',
            'number',
            'date',
            'select',
            'checkbox_multiple',
            'checkbox_yesno',
            'textarea',
            'email',
            'phone'
        ];

        $enumString = "'" . implode("','", $oldValues) . "'";

        DB::statement("ALTER TABLE `$table` MODIFY `$column` ENUM($enumString) NOT NULL");
    }
};