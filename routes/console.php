use Illuminate\Support\Facades\Schedule;

/* 8 hour location save */
Schedule::command('attendance:save-eight-hour-location')->hourly();

/* auto checkout first */
Schedule::command('attendance:auto-checkout')->dailyAt('00:01');

/* mark absent later */
Schedule::command('attendance:mark-absent')->dailyAt('00:10');

/* reminders */
Schedule::command('attendance:reminder')->everyFifteenMinutes();

/* checkout reminder */
Schedule::command('reminder:checkout')->hourly();

/* monthly report */
Schedule::command('attendance:send-monthly-report')
    ->monthlyOn(1, '09:00');