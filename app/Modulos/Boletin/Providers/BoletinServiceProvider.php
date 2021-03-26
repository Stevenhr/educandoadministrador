<?php

namespace App\Modulos\Boletin\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Boletin\Repository\BoletinRepository;

class BoletinServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Boletin\Interfaces\BoletinInterface', function($app)
        {
            return new BoletinRepository;
        });
    }
}