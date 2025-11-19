<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected $commands = [
        \App\Console\Commands\ExpireLandlordCodes::class,
    ];
    
   protected function schedule(Schedule $schedule)
{
    $hour = config('app.hour');
    $min = config('app.min');
    $scheduledInterval = $hour !== '' ? ( ($min !== '' && $min != 0) ?  $min .' */'. $hour .' * * *' : '0 */'. $hour .' * * *') : '*/'. $min .' * * * *';

    if (env('IS_DEMO')) {
        $schedule->command('migrate:fresh --seed')->cron($scheduledInterval);
    }

    // ✅ Check landlord code expiry kila siku saa 12:00 usiku
    $schedule->command('codes:expire')->dailyAt('00:00');
}


    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
    
}
