<?php

namespace App\Modulos\GruposAcademicos\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\GruposAcademicos\Repository\GruposAcademicosRepository;

class GruposAcademicosServiceProvider extends ServiceProvider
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
        $this->app->bind('App\Modulos\GruposAcademicos\Repository\GruposAcademicosInterface', function($app)
        {
            return new GruposAcademicosRepository;
        });
    }
}
