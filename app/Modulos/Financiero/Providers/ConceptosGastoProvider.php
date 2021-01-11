<?php

namespace App\Modulos\Financiero\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Financiero\ConceptosGastoRepository;


class ConceptosGastoProvider extends ServiceProvider
{

    public function boot()
    {
        
    }


    public function register()
    {
        $this->app->bind('App\Modulos\Financiero\ConceptosGastoInterface', function($app)
        {
            return new ConceptosGastoRepository;
        });
    }
}
