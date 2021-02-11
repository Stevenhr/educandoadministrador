<?php

namespace App\Modulos\Sabana\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Sabana\Repository\SabanaRepository;

class SabanaServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Sabana\Interfaces\SabanaInterface', function($app)
        {
            return new SabanaRepository;
        });
    }
}
