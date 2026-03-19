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
        Schema::create('manager_employee', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('manager_id');
            $table->unsignedBigInteger('employee_id');

            $table->timestamps();

            // Prevent duplicate assignments (same manager–employee pair)
            $table->unique(['manager_id', 'employee_id']);

            // Foreign key constraints
            $table->foreign('manager_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manager_employee');
    }
};
