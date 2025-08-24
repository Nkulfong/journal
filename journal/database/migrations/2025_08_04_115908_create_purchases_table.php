<?php

// database/migrations/..._create_purchases_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('edition_id')->constrained()->cascadeOnDelete();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            // On s'assure qu'un utilisateur ne peut acheter la même édition qu'une seule fois
            $table->unique(['user_id', 'edition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
