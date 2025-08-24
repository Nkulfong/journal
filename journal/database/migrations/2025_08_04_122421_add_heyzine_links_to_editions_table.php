<?php

// database/migrations/..._add_heyzine_links_to_editions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('editions', function (Blueprint $table) {
            $table->string('heyzine_public_link')->nullable()->after('description');
            $table->string('heyzine_private_link')->nullable()->after('heyzine_public_link');
        });
    }

    public function down(): void
    {
        Schema::table('editions', function (Blueprint $table) {
            $table->dropColumn('heyzine_public_link');
            $table->dropColumn('heyzine_private_link');
        });
    }
};
