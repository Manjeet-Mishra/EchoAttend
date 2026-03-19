<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Basic Info
            $table->string('employee_code')->nullable();
            $table->string('phone');
            $table->text('address');

            // Work Info (Admin only)
            $table->string('department');
            $table->string('designation');
            $table->date('joining_date');
            $table->enum('employment_type', ['Full-time','Half-time','Intern','WFH'])->nullable();

            // Personal/Health Info (Employee editable)
            $table->string('blood_group')->nullable();
            $table->date('dob');
            $table->enum('gender', ['Male','Female','Other']);
            $table->string('emergency_contact')->nullable();

            // Account Info (Admin only)
            $table->enum('status', ['pending','approved','frozen'])->default('pending');
            $table->enum('role', ['employee','admin'])->default('employee');

            // Salary Info (Admin only)
            $table->decimal('basic_salary', 10, 2)->nullable();
            $table->string('bank_account')->nullable();
            $table->string('ifsc_code')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_details');
    }
};
