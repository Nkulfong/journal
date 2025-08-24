<?php

// database/migrations/..._add_payment_info_to_purchases_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->string('payment_screenshot_path')->nullable()->after('paid_at');
            $table->string('whatsapp_number')->nullable()->after('payment_screenshot_path');
        });
    }

    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('payment_screenshot_path');
            $table->dropColumn('whatsapp_number');
        });
    }
};
