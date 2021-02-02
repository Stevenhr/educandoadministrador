<?php

namespace App\Modulos\Nota\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Nota\Repository\NotaRepository;

class NotaServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Nota\Interfaces\NotaInterface', function($app)
        {
            return new NotaRepository;
        });
    }
}
