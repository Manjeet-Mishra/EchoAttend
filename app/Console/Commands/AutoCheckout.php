<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use Carbon\Carbon;

class AutoCheckout extends Command
{
    protected $signature = 'attendance:auto-checkout';
    protected $description = 'Auto checkout employees at midnight if they forgot to checkout';

    public function handle(): int
    {
        $today = Carbon::today();

        // ✅ Fetch all attendance where checkout is missing
        $records = Attendance::where('status', 'present')
            ->whereNull('checkout_time')
            ->whereDate('date', '<=', $today) // ✅ Current day included when time is past midnight
            ->get();

        foreach ($records as $r) {
            // ✅ Set checkout time as 23:59:59 of that same day
            $r->checkout_time = Carbon::parse($r->date)->endOfDay();
            $r->is_auto_checkout = true; // ✅ Auto flag
            $r->save();
        }

        $this->info("✅ Auto checkout completed for " . count($records) . " employees.");
        return self::SUCCESS;
    }
}
