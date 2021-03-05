<?php

namespace App\Modulos\Comunicado\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Comunicado\Repository\ComunicadoRepository;

class ComunicadoServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\Comunicado\Interfaces\ComunicadoInterface', function($app)
        {
            return new ComunicadoRepository;
        });
    }
}
