<?php

namespace App\Modulos\Area\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Area\Repository\AreaRepository;

class AreaServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Area\Repository\AreaInterface', function($app)
        {
            return new AreaRepository;
        });
    }
}