<?php 

namespace App\Modulos\Matricula\Providers;

use Illuminate\Support\ServiceProvider;
use App\Modulos\Matricula\Repository\MatriculaRepository;

class MatriculaServiceProvider extends ServiceProvider
{

	public function boot()
	{

	}

	public function register()
	{
        $this->app->bind('App\Modulos\Matricula\Repository\MatriculaInterface', function($app)
        {
            return new MatriculaRepository;
        });
	}

}
