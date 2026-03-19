<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Mail;
use App\Mail\MonthlyAttendanceReport;

class SendMonthlyAttendanceReport extends Command
{
    protected $signature = 'attendance:send-monthly-report';
    protected $description = 'Send monthly attendance report to all employees';

    public function handle()
    {
        $month = now()->subMonth()->format('Y-m');

        $controller = new AttendanceController();

        $users = User::where('role','employee')
            ->where('status','approved')
            ->get();

        foreach ($users as $user) {

            $summary = $controller->monthlySummary($user->id, $month);

            $data = [
                'name'=>$user->name,
                'month'=>$month,
                'totalDays'=>$summary['totalDays'],
                'workingDays'=>$summary['workingDays'],
                'present'=>$summary['present'],
                'absent'=>$summary['absent'],
                'leave'=>$summary['leave']
            ];

            Mail::to($user->email)
                ->send(new MonthlyAttendanceReport($data));
        }

        $this->info('Monthly attendance emails sent.');
    }
}