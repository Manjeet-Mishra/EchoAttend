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
        Schema::table('week_offs', function (Blueprint $table) {
            // Add company_code column (nullable for now to avoid issues with existing data)
            $table->string('company_code')->nullable()->after('id')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('week_offs', function (Blueprint $table) {
            $table->dropColumn('company_code');
        });
    }
};
