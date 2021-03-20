<?php

namespace App\Modulos\Logro\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Logro\Repository\LogroRepository;

class LogroServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Logro\Interfaces\LogroInterface', function($app)
        {
            return new LogroRepository;
        });
    }
}
