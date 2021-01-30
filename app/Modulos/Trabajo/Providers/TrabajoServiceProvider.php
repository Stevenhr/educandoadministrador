<?php

namespace App\Modulos\Trabajo\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Trabajo\Repository\TrabajoRepository;

class TrabajoServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Trabajo\Interfaces\TrabajoInterface', function($app)
        {
            return new TrabajoRepository;
        });
    }
}
