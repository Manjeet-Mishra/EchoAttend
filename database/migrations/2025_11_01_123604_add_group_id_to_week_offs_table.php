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
    Schema::table('week_offs', function (Blueprint $table) {
        $table->unsignedBigInteger('group_id')->nullable()->after('company_code');
        $table->foreign('group_id')->references('id')->on('shift_groups')->onDelete('cascade');
    });
}

};
