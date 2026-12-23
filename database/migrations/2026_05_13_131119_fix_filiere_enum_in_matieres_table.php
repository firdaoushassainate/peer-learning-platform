<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tronc_commun', 'filiere_nom') NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tron_commun', 'filiere_nom') NOT NULL");
    }
};
