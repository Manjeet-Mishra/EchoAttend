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
        Schema::table('attendances', function (Blueprint $table) {
            // ✅ Check-in location
            if (!Schema::hasColumn('attendances', 'checkin_lat')) {
                $table->decimal('checkin_lat', 10, 7)->nullable()->after('checkin_time');
            }
            if (!Schema::hasColumn('attendances', 'checkin_lng')) {
                $table->decimal('checkin_lng', 10, 7)->nullable()->after('checkin_lat');
            }

            // ✅ Check-in photo
            if (!Schema::hasColumn('attendances', 'checkin_photo')) {
                $table->string('checkin_photo')->nullable()->after('checkin_lng');
            }

            // ✅ Check-out location
            if (!Schema::hasColumn('attendances', 'checkout_lat')) {
                $table->decimal('checkout_lat', 10, 7)->nullable()->after('checkout_time');
            }
            if (!Schema::hasColumn('attendances', 'checkout_lng')) {
                $table->decimal('checkout_lng', 10, 7)->nullable()->after('checkout_lat');
            }

            // ✅ Check-out photo
            if (!Schema::hasColumn('attendances', 'checkout_photo')) {
                $table->string('checkout_photo')->nullable()->after('checkout_lng');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $columns = ['checkin_lat','checkin_lng','checkin_photo','checkout_lat','checkout_lng','checkout_photo'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('attendances', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
