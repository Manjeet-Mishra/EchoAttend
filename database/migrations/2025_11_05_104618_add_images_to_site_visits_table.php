<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_visits', function (Blueprint $table) {
            // ✅ Add image columns for in-time and out-time
            if (!Schema::hasColumn('site_visits', 'in_image')) {
                $table->string('in_image')->nullable()->after('in_time');
            }

            if (!Schema::hasColumn('site_visits', 'out_image')) {
                $table->string('out_image')->nullable()->after('out_time');
            }
        });
    }

    public function down(): void
    {
        Schema::table('site_visits', function (Blueprint $table) {
            if (Schema::hasColumn('site_visits', 'in_image')) {
                $table->dropColumn('in_image');
            }
            if (Schema::hasColumn('site_visits', 'out_image')) {
                $table->dropColumn('out_image');
            }
        });
    }
};
