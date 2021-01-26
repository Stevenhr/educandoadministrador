<?php

namespace App\Modulos\Asignatura\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Asignatura\Repository\AsignaturaRepository;

class AsignaturaServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Asignatura\Repository\AsignaturaInterface', function($app)
        {
            return new AsignaturaRepository;
        });
    }
}
