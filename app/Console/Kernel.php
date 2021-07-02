<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Modulos\Boletin\Controllers\BoletinController;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
        'App\Console\Commands\TesTack'
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        //$jobInstance = new \App\Console\Commands\TesTack();
        //$schedule->job($jobInstance)->everyMinute();
        // $schedule->command('test:task')->everyMinute();
        //          ->hourly();
        $schedule->call(join('@', [ BoletinController::class, 'prueba_job' ]))->everyMinute();
       // $schedule->call('App/Modulos/Boletin/Controllers/BoletinController@prueba_job')->everyMinute()->appendOutputTo(storage_path('logs/inspire.log'));;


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
