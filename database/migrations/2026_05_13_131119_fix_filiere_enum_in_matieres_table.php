<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tronc_commun', 'filiere_nom') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tron_commun', 'filiere_nom') NOT NULL");
    }
};
