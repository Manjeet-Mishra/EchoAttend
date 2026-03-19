<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('conveyance_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('conveyance_request_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('travel_date');

            $table->string('from_location');
            $table->string('to_location');

            $table->string('purpose');

            $table->string('mode_of_transport');

            $table->decimal('kilometer', 8, 2)->nullable();

            $table->decimal('amount', 10, 2);

            $table->text('remark')->nullable();

            $table->string('attachment')->nullable();

            $table->boolean('locked')->default(false); // row submit hone ke baad edit block

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conveyance_items');
    }
};