<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;

class MarkDailyAbsent extends Command
{
    protected $signature = 'attendance:mark-absent';
    protected $description = 'Mark all employees as absent at start of the day';

    public function handle()
{
    // Kal ki date
    $date = Carbon::yesterday()->toDateString();

    $employees = User::where('role', 'employee')
        ->where('status', 'approved')
        ->get();

    foreach ($employees as $emp) {

        // Check approved leave for that date
        $onLeave = $emp->leaves()
            ->where('status', 'approved')
            ->whereDate('from_date', '<=', $date)
            ->whereDate('to_date', '>=', $date)
            ->exists();

        if ($onLeave) continue;

        // Check attendance already exists
        $already = Attendance::where('user_id', $emp->id)
            ->whereDate('date', $date)
            ->exists();

        if (!$already) {
            Attendance::create([
                'user_id' => $emp->id,
                'date' => $date,
                'status' => 'absent',
            ]);
        }
    }

    $this->info("✅ Absents marked for {$date}");
}
}
