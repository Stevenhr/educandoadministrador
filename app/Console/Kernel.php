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
        \App\Console\Commands\ConsolidarNotasEspecifico::class,
        \App\Console\Commands\ConsolidarNotas::class,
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
        //$schedule->command('test:task')->everyMinute();
        //          ->hourly();
        
       // '' $schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job_P4' ]))->everyMinute();
        // $schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job_P1' ]))->everyMinute();
        //$schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job_P2' ]))->everyMinute();
         
        // ''$schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job_P3' ]))->everyMinute();
        
        // $schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job_P2' ]))->everyMinute();
        //$schedule->call(join('@', [ BoletinController::class, 'actualizar_notas_puesto_job' ]))->everyMinute()->between('21:00', '2:00');
       // $schedule->call('App/Modulos/Boletin/Controllers/BoletinController@prueba_job')->everyMinute()->appendOutputTo(storage_path('logs/inspire.log'));;
       //$schedule->command('notas:consolidar-especifico --vigencia=2673 --periodo=2521')  // PERIODO UNO
         //    ->dailyAt('02:30')  // todos los días a las 11:00 pm
           //  ->appendOutputTo(storage_path('logs/consolidado-notas.log'));

       //$schedule->command('notas:consolidar-especifico --vigencia=2673 --periodo=2522') // PERIODO DOS
           //  ->dailyAt('23:10')  // todos los días a las 11:00 pm
             //->appendOutputTo(storage_path('logs/consolidado-notas.log'));
//puedo enviar en el  command variables vigencia y periodo para que el comando sea mas dinamico y no tenga que crear un comando por cada periodo o vigencia.
        $schedule->command('notas:consolidar-especifico --vigencia=2674 --periodo=2521')
            ->dailyAt('23:20')
            ->withoutOverlapping()
            ->runInBackground();

        $schedule->command('notas:consolidar-especifico --vigencia=2674 --periodo=2522')
            ->dailyAt('04:00')
            ->withoutOverlapping()
            ->runInBackground();

        //$schedule->command('notas:consolidar')
             //->dailyAt('22:00') // Cambia la hora según lo necesites
             //->withoutOverlapping()
             //->runInBackground();

        //$schedule->command('notas:consolidar')
             //->dailyAt('04:00') // Cambia la hora según lo necesites
             //->withoutOverlapping()
             //->runInBackground();
        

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
