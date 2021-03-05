<?php

namespace App\Modulos\Circular\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Circular\Repository\CircularRepository;

class CircularServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Circular\Interfaces\CircularInterface', function($app)
        {
            return new CircularRepository;
        });
    }
}