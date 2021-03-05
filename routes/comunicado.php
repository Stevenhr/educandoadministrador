<?php

Route::group(['prefix' => 'comunicado', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Comunicado\\Controllers\\";

    Route::get('/inicio-comunicado', [
        'uses' => $controller.'ComunicadoController@index',
        'as' => 'inicio_comunicado'
    ]);

    Route::post('/obtener-estudiantes', [
        'uses' => $controller.'ComunicadoController@api_estudiantes',
        'as' => 'api_estudiantes'
    ]);

    Route::post('/crear-comunicado', [
        'uses' => $controller.'ComunicadoController@store',
        'as' => 'crear_comunicado'
    ]);

    Route::post('/mostrar-comunicado', [
        'uses' => $controller.'ComunicadoController@mostrarComunicado',
        'as' => 'mostrar_comunicado'
    ]);

}); 