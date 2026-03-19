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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date'); // one row per day per user
            $table->enum('status', ['present', 'absent', 'leave'])->nullable();
            $table->timestamp('checkin_time')->nullable();
            $table->timestamp('checkout_time')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); // for leave
            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();

            // ✅ Check-in location
            $table->decimal('location_lat', 10, 7)->nullable();
            $table->decimal('location_lng', 10, 7)->nullable();

            // ✅ 8 hour later location
            $table->decimal('eight_hour_lat', 10, 7)->nullable();
            $table->decimal('eight_hour_lng', 10, 7)->nullable();

            // ✅ Attendance photo
            $table->string('photo_path')->nullable();

            // ✅ Auto checkout flag
            $table->boolean('is_auto_checkout')->default(false);

            $table->timestamps();

            $table->unique(['user_id', 'date']); // 1 attendance per day per user
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
