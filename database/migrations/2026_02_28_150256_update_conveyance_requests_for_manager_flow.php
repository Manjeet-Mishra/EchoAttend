<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conveyance_requests', function (Blueprint $table) {

            // Modify status enum
            $table->enum('status', [
                'draft',
                'submitted',
                'manager_approved',
                'manager_rejected',
                'approved',
                'paid'
            ])->default('draft')->change();

            // Manager columns
            $table->foreignId('manager_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('users')
                  ->nullOnDelete();

            $table->text('manager_reject_reason')
                  ->nullable()
                  ->after('manager_id');

            // Future accountant use
            $table->foreignId('accountant_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('paid_at')
                  ->nullable();
        });
    }

    public function down(): void
{
    Schema::table('conveyance_requests', function (Blueprint $table) {

        $table->dropForeign(['manager_id']);
        $table->dropForeign(['accountant_id']);

        $table->dropColumn([
            'manager_id',
            'manager_reject_reason',
            'accountant_id',
            'paid_at'
        ]);

        $table->enum('status', ['draft', 'submitted', 'approved', 'rejected'])
              ->default('draft')
              ->change();
    });
}
};
