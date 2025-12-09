<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\FinalizarPedidos;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        /**
         * Config Crontab on linux
         * https://crontabjob.com/how-to-add-crontab-jobs-in-linux-unix/
         * @example code crontab: * * * * * cd /path_to_project && /usr/local/php/7.4/bin/php ./artisan schedule:run && /usr/local/php/7.4/bin/php ./artisan queue:work --stop-when-empty >> /dev/null 2>&1
         */
        
        // $schedule->command('inspire')->hourly();
        $schedule->job(new FinalizarPedidos)->daily();
        $schedule->command('activitylog:clean')->monthly();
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
