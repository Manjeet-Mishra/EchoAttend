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
    Schema::create('shift_groups', function (Blueprint $table) {
        $table->id();
        $table->string('group_name');
        $table->time('start_time');
        $table->time('end_time');
        $table->string('company_code')->index();
        $table->unsignedBigInteger('created_by')->nullable();
        $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        $table->timestamps();
    });
}

};
