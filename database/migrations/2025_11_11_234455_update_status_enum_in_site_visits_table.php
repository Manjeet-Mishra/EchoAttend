<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Safely expand the ENUM to include all old + new values
        DB::statement("ALTER TABLE site_visits MODIFY status ENUM('active', 'completed', 'pending', 'done') DEFAULT 'pending'");
    }

    public function down(): void
    {
        // 🔁 Revert to the previous definition if rolled back
        DB::statement("ALTER TABLE site_visits MODIFY status ENUM('active', 'completed', 'pending') DEFAULT 'active'");
    }
};
