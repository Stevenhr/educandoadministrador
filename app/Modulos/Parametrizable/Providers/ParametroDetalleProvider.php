<?php

namespace App\Modulos\Parametrizable\Providers;

use Illuminate\Support\ServiceProvider;
use educando\usuario\Repository\ParametroDetalleRepository;


class ParametroDetalleProvider extends ServiceProvider
{

    public function boot()
    {
        
    }


    public function register()
    {
        $this->app->bind('App\Modulos\Parametrizable\Interfaces\ParametroDetalleInterface', function($app)
        {
            return new ParametroDetalleRepository;
        });
    }
}
