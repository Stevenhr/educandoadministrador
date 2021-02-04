<?php

namespace App\Modulos\Observador\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Observador\Repository\ObservadorRepository;

class ObservadorServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Observador\Interfaces\ObservadorInterface', function($app)
        {
            return new ObservadorRepository;
        });
    }
}
