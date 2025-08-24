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
            // Ajoute une colonne pour stocker l'ID de l'administrateur qui a validé le paiement.
            // La colonne est nullable pour les paiements qui n'ont pas encore été validés.
            $table->unsignedBigInteger('paid_by_admin_id')->nullable()->after('paid_at');

            // Ajoute une clé étrangère pour faire le lien avec la table 'users'.
            $table->foreign('paid_by_admin_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null'); // Si l'admin est supprimé, la valeur est mise à null.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropForeign(['paid_by_admin_id']);
            $table->dropColumn('paid_by_admin_id');
        });
    }
};
