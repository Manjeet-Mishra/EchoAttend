<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'admin_level')) {
                $table->enum('admin_level', ['none', 'level_1', 'head'])
                      ->default('none')
                      ->after('role');
            }
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'admin_level')) {
                $table->dropColumn('admin_level');
            }
        });
    }
};
