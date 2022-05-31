<?php

Route::group(['prefix' => 'observador', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Observador\\Controllers\\";

    Route::get('/anotaciones', [
        'uses' => $controller.'ObservadorController@index',
        'as' => 'anotaciones'
    ]);

    Route::post('/create', [
        'uses' => $controller.'ObservadorController@store',
        'as' => 'create_observacion'
    ]);

    Route::post('/obtenerTabla', [
        'uses' => $controller.'ObservadorController@data',
        'as' => 'obtener_tabla_observaciones'
    ]);

    Route::post('/obtener-estudiantes', [
        'uses' => $controller.'ObservadorController@api_estudiantes',
        'as' => 'api_estudiantes'
    ]);

    Route::get('/obtenerObservacion/{id}', [
        'uses' => $controller.'ObservadorController@editar',
        'as' => 'obtener_observacion'
    ]);

    Route::get('/eliminarObservacion/{id}', [
        'uses' => $controller.'ObservadorController@eliminar',
        'as' => 'eliminar_observacion'
    ]);

    Route::get('/anotaciones-estudiantes', [
        'uses' => $controller.'ObservadorController@index_estudiante',
        'as' => 'anotaciones_estudiantes'
    ]);

    Route::post('/update_estudiante', [
        'uses' => $controller.'ObservadorController@update_estudiante',
        'as' => 'edit_observacion_estudiante'
    ]);

    Route::get('/vista-anotaciones', [
        'uses' => $controller.'ObservadorController@indexVistaDocente',
        'as' => 'vista-anotaciones'
    ]);

    Route::post('/obtenerTablaCoor', [
        'uses' => $controller.'ObservadorController@dataCoor',
        'as' => 'obtener_tabla_observaciones_coor'
    ]);

    Route::post('/obtenerTablaICoor', [
        'uses' => $controller.'ObservadorController@dataICoor',
        'as' => 'obtener_tabla_inasistencia_coor'
    ]);

    Route::get('/ver/{archivo}/{disk}',[
        'uses' => $controller.'ObservadorController@ver_archivo_observacion',
        'as' => 'ver_archivo_observacion'
    ]);

}); 