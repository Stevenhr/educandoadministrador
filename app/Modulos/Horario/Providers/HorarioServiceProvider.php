<?php

namespace App\Modulos\Horario\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Horario\Repository\HorarioRepository;

class HorarioServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind('App\Modulos\Horario\Interfaces\HorarioInterface', function($app)
        {
            return new HorarioRepository;
        });
    }
}
