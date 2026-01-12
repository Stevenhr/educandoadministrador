<?php
session_start();
//session_set_cookie_params(5000000000, "/");

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
use App\Http\Controllers\PruebaRedisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
    Auth::routes();
    $controller = "\\App\\Modulos\\Home\\Controllers\\";
    Route::match(['post','any'], '/permiso', $controller.'HomeController@permiso');
    Route::post('logout', 'Auth\LoginController@logout')->name('logout');
    
    Route::get('/inicio', [  
        'uses' => $controller .'HomeController@inicio' ,
        'as' => 'inicio' 
    ]);       

    Route::get(
        'prueba/redis/boletin/{estudiante}/{periodo}/{vigencia}',
        'PruebaRedisController@boletin'
    );

    Route::group(['middleware' => 'auth'], function()
    {
        Route::get('/', '\App\Modulos\Home\Controllers\HomeController@permiso')->name('permiso');


        Route::get('reporte_uno', [
            'as' => 'reporte_uno',
            'uses' => 'HomeController@inicio'
        ]);
    
        Route::get('configuracion', function()
        {
            return view('secciones.configuracion.inicio', []);
        })->name('configuracion');


        Route::get('/test-consolidado/{estudiante}/{grupo}/{vigencia}/{periodo}', function ($estudiante, $grupo, $vigencia, $periodo) {
            $servicio = new \App\Services\NotasConsolidadorService();
            $ok = $servicio->procesarEstudiante($estudiante, $grupo, $vigencia, $periodo);

            return response()->json(['status' => $ok ? 'ok' : 'error']);
        });

        
    });


