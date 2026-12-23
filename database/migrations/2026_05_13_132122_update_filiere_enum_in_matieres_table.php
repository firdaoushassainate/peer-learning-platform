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

        // Étape 1 : passer en VARCHAR pour lever toute contrainte ENUM
        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere VARCHAR(20) NOT NULL DEFAULT ''");

        // Étape 2 : vider les anciennes valeurs incompatibles
        DB::statement("UPDATE matieres SET filiere = 'GL' WHERE filiere NOT IN ('tronc_commun','2IA','2SCL','BI&A','CSCMC','D2S','GD','GL','IDF','SSE')");

        // Étape 3 : appliquer le nouvel ENUM complet
        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tronc_commun','2IA','2SCL','BI&A','CSCMC','D2S','GD','GL','IDF','SSE') NOT NULL");
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere VARCHAR(20) NOT NULL DEFAULT ''");
        DB::statement("ALTER TABLE matieres MODIFY COLUMN filiere ENUM('tronc_commun','filiere_nom') NOT NULL");
    }
};
