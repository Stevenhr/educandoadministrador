<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * This namespace is applied to your controller routes.
     *
     * In addition, it is set as the URL generator's root namespace.
     *
     * @var string
     */
    protected $namespace = 'App\Http\Controllers';
    protected $namespaceApp = 'App';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        //

        parent::boot();
    }

    /**
     * Define the routes for the application.
     *
     * @return void
     */
    public function map()
    {
        $this->mapWebModuloRoutes();
        
        $this->mapApiRoutes();

        $this->mapWebRoutes();
        $this->mapAuditoriaRoutes();
        $this->mapPerfilRoutes();
        $this->mapPerfilesRoutes();
        $this->mapActividadesRoutes();
        $this->mapUsuarioRoutes();
        $this->mapUsuariosGruposTrabajoRoutes();
        $this->mapMatriculaRoutes();
        $this->mapSeminarioRoutes();
        $this->mapGruposAcademicosRoutes();
        $this->mapFinancieroRoutes();
        $this->mapAsignaturasRoutes();
        $this->mapDocenteRoutes();
        $this->mapTrabajoRoutes();
        $this->mapHorarioRoutes();
        $this->mapAsistenciaRoutes();
        $this->mapObservadorRoutes();
        $this->mapSabanaRoutes();
        $this->mapTutorialRoutes();
        $this->mapSedimoRoutes();
        $this->mapComunicadoRoutes();
        $this->mapCircularRoutes();
        $this->mapReportesRoutes();
        $this->mapInsigniaRoutes();
        $this->mapLogroRoutes();
        $this->mapPermisoRoutes();
        $this->mapBoletinRoutes();
        $this->mapEvaluacionRoutes();
        $this->mapApiTrabajoRoutes();
        $this->mapApiNotasRoutes();
        $this->mapConceptoRoutes();
        //
    }

    /**
     * Define the "web" routes for the application.
     *
     * These routes all receive session state, CSRF protection, etc.
     *
     * @return void
     */
    protected function mapWebRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/web.php'));
    }

     protected function mapWebModuloRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/modulo.php'));
    }

    protected function mapPerfilRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/perfil.php'));
    }


    protected function mapAuditoriaRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/auditoria.php'));
    }    

    protected function mapPerfilesRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/perfiles.php'));
    }

    protected function mapActividadesRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/actividad.php'));
    }

    protected function mapUsuarioRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/usuarios.php'));
    }

    protected function mapUsuariosGruposTrabajoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/grupos-trabajo.php'));
    } 

    protected function mapMatriculaRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/matricula.php'));
    } 

    protected function mapSeminarioRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/seminario.php'));
    }  

    protected function mapGruposAcademicosRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/grupos-academicos.php'));
    } 

    protected function mapFinancieroRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/financiero.php'));
    } 

    protected function mapAsignaturasRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespace)
             ->group(base_path('routes/asignatura.php'));
    } 

    protected function mapDocenteRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/docente.php'));
    } 


    protected function mapTrabajoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/trabajo.php'));
    } 

    protected function mapHorarioRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/horario.php'));
    } 

    protected function mapAsistenciaRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/asistencia.php'));
    } 

    protected function mapObservadorRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/observador.php'));
    } 

    protected function mapSabanaRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/sabana.php'));
    } 

    protected function mapTutorialRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/tutorial.php'));
    }

     protected function mapSedimoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/sedimo.php'));
    } 

    protected function mapComunicadoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/comunicado.php'));
    } 

    protected function mapCircularRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/circular.php'));
    } 

     protected function mapInsigniaRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/insignia.php'));
    } 

    protected function mapReportesRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/reportes.php'));
    } 

    protected function mapLogroRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/logro.php'));
    } 

    protected function mapPermisoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/permiso.php'));
    } 

    protected function mapBoletinRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/boletin.php'));
    } 

    protected function mapEvaluacionRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/evaluacion.php'));
    }

    protected function mapConceptoRoutes()
    {
        Route::middleware('web')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/concepto.php'));
    }

    /**
     * Define the "api" routes for the application.
     *
     * These routes are typically stateless.
     *
     * @return void
     */
    protected function mapApiRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespace)
             ->group(base_path('routes/api.php'));
    }

    protected function mapApiTrabajoRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/apiRest/trabajo.php'));
    }

    protected function mapApiNotasRoutes()
    {
        Route::prefix('api')
             ->middleware('api')
             ->namespace($this->namespaceApp)
             ->group(base_path('routes/apiRest/notas.php'));
    }
}
