<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_visits', function (Blueprint $table) {
            $table->id();
            
            // Relationship with users
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Core visit details
            $table->date('visit_date');
            $table->timestamp('in_time')->nullable();
            $table->timestamp('out_time')->nullable();
            $table->string('location_in')->nullable();
            $table->string('location_out')->nullable();
            $table->text('description')->nullable();
            $table->string('complain_number')->nullable();

            // Advanced tracking fields
            $table->enum('checkin_mode', ['manual', 'app', 'qr', 'geofence'])->default('app');
            $table->string('device_info')->nullable();
            $table->string('ip_address', 45)->nullable(); // supports IPv6
            $table->enum('validation_flag', ['auto', 'manual', 'approved'])->default('auto');
            $table->enum('status', ['active', 'completed', 'pending'])->default('active');

            // System timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');
    }
};
