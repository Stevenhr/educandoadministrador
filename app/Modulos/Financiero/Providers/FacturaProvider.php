<?php

namespace App\Modulos\Financiero\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Financiero\Repository\FacturaRepository;


class FacturaProvider extends ServiceProvider
{

    public function boot()
    {
        
    }


    public function register()
    {
        $this->app->bind('App\Modulos\Financiero\Interfaces\FacturaInterface', function($app)
        {
            return new FacturaRepository;
        });
    }
}
