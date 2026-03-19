<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use Carbon\Carbon;

class SaveEightHourLocation extends Command
{
    protected $signature = 'attendance:save-eight-hour-location';
    protected $description = 'Save employee location 8 hours after check-in';

    public function handle(): int
    {
        $now = Carbon::now();

        // वो records जिनका check-in हुआ है लेकिन checkout नहीं
        $attendances = Attendance::where('status', 'present')
            ->whereNotNull('checkin_time')
            ->whereNull('checkout_time')
            ->whereNull('eight_hour_lat') // पहले से save न हो
            ->get();

        foreach ($attendances as $attendance) {
            $checkinPlus8 = Carbon::parse($attendance->checkin_time)->addHours(8);

            if ($now->greaterThanOrEqualTo($checkinPlus8)) {
                // ❗NOTE: यहाँ real-time location लेना possible नहीं है (Laravel server background में खुद location fetch नहीं कर सकता)
                // लेकिन हम last known location को ही store करेंगे ताकि पता चले employee कहाँ था

                $attendance->eight_hour_lat = $attendance->location_lat;
                $attendance->eight_hour_lng = $attendance->location_lng;
                $attendance->save();

                $this->info("✅ 8-hour location saved for user_id {$attendance->user_id}");
            }
        }

        return self::SUCCESS;
    }
}
