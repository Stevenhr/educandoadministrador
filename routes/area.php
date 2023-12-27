<?php
use Illuminate\Support\Facades\Route;
Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Area\\Controllers\\";

    Route::resource('areas', $controller.'AreaController');

    Route::post('/crear-area', [
        'uses' => $controller.'AreaController@crearArea',
        'as' => 'crear_area'
    ]);

    Route::post('/obtenerTablaAreas', [
        'uses' => $controller.'AreaController@obtener_tabla_areas',
        'as' => 'obtener_tabla_areas'
    ]);

    Route::get('/eliminarGestionAreas/{id}', [
        'uses' => $controller.'AreaController@destroy',
        'as' => 'eliminargestionareas'
    ]);
    
    Route::get('/obtenerGestionAreas/{id}', [
        'uses' => $controller.'AreaController@edit',
        'as' => 'obtenergestionareas'
    ]);

    Route::put('/save/{id}', [
        'uses' => $controller.'AreaController@update',
        'as' => 'save_area'
    ]);

});