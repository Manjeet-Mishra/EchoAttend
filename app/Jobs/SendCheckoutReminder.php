<?php

namespace App\Jobs;

use App\Models\Attendance;
use App\Services\WhatsAppService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class SendCheckoutReminder implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public function handle(WhatsAppService $whatsapp)
  {
    // Find attendances where employee checked-in but not checked-out after 10 hours
    $attendances = Attendance::whereNotNull('checkin_time')
      ->whereNull('checkout_time')
      ->where('date', today())
      ->where('checkin_time', '<=', Carbon::now()->subHours(10))
      ->with('user')
      ->get();

    foreach ($attendances as $attendance) {
      if ($attendance->user && $attendance->user->phone) {
        $message = "⏰ Reminder: Dear {$attendance->user->name}, you checked in today at "
          . $attendance->checkin_time->format('H:i')
          . " but have not checked out yet. Please don't forget to check out.";

        $whatsapp->sendMessage($attendance->user->phone, $message);
      }
    }
  }
}
