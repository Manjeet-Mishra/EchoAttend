<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conveyance_requests', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->date('from_date');
            $table->date('to_date');

            $table->decimal('total_amount', 10, 2)->default(0);

            $table->enum('type', ['local', 'vehicle']); // same blade, different type

            $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])
                  ->default('draft');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conveyance_requests');
    }
};
