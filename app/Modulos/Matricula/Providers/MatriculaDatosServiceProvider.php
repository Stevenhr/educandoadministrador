<?php 

namespace App\Modulos\Matricula\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Matricula\Repository\MatriculaDatosRepository;

class MatriculaDatosServiceProvider extends ServiceProvider
{

	public function boot()
	{

	}

	public function register()
	{
        $this->app->bind('App\Modulos\Matricula\Repository\MatriculaDatosInterface', function($app)
        {
            return new MatriculaDatosRepository;
        });
	}

}