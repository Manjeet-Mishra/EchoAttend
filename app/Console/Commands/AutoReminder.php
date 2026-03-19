<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Services\WhatsAppService;

class AutoReminder extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $signature = 'attendance:reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminder after 10 hours if user not checked out';

    /**
     * WhatsApp Service instance
     *
     * @var WhatsAppService
     */
    protected $whatsapp;

    /**
     * Create a new command instance.
     */
    public function __construct(WhatsAppService $whatsapp)
    {
        parent::__construct();
        $this->whatsapp = $whatsapp;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $attendances = Attendance::where('status', 'present')
            ->whereNull('checkout_time')
            ->where('checkin_time', '<=', now()->subHours(10))
            ->get();

        if ($attendances->isEmpty()) {
            $this->info("ℹ️ No pending checkouts found.");
            return self::SUCCESS;
        }

        foreach ($attendances as $attendance) {
            $user = $attendance->user;

            if ($user && $user->phone) {
                $message = "Hi {$user->name}, आपने अभी तक Check-Out नहीं किया है। कृपया Logout करें ✅";

                $response = $this->whatsapp->sendMessage($user->phone, $message);

                if (isset($response['messages'])) {
                    $this->info("✅ Reminder sent to {$user->phone}");
                } else {
                    $this->error("❌ Failed to send reminder to {$user->phone} | Response: " . json_encode($response));
                }
            }
        }

        return self::SUCCESS;
    }
}
