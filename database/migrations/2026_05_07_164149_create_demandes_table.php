<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('sujet');
            $table->text('description');
            $table->date('date_demande');
            $table->enum('statut_demande', ['en_attente', 'acceptee', 'refusee'])->default('en_attente');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('seance_id')->nullable()->constrained()->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demandes');
    }
};
