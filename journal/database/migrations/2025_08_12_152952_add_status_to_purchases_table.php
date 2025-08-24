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
        Schema::table('purchases', function (Blueprint $table) {
            // Ajoute une nouvelle colonne 'status' après la colonne 'edition_id'
            // avec une valeur par défaut 'pending'.
            $table->string('status')->default('pending')->after('edition_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            // Supprime la colonne 'status' si on annule la migration.
            $table->dropColumn('status');
        });
    }
};
