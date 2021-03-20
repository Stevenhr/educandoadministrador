<?php

Route::group(['prefix' => 'logro', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Logro\\Controllers\\";

    Route::get('/inicio-logros', [
        'uses' => $controller.'LogroController@inicio_logros',
        'as' => 'inicio_logros'
    ]);

    Route::get('/obtener-asignaturas-grado/{idGrado}/{idVigencia}', [
        'uses' => $controller.'LogroController@obtener_asignaturas_por_grado',
        'as' => 'obtener_asignaturas_grado'
    ]);

    Route::post('/nuevo-logro', [
        'uses' => $controller.'LogroController@store',
        'as' => 'nuevo_logro'
    ]);

    Route::post('/obtener-tabla-logros', [
        'uses' => $controller.'LogroController@obtener_tabla_logros',
        'as' => 'obtener_tabla_logros'
    ]);

    Route::get('/eliminarLogro/{id}', [
         'uses' => $controller.'LogroController@eliminar',
        'as' => 'eliminarlogro'
    ]);

    Route::get('/obtenerLogroModificar/{id}', [
        'uses' => $controller.'LogroController@edit',
        'as' => 'obtenerlogromodificar'
    ]);

    Route::post('/actualizar-logro', [
        'uses' => $controller.'LogroController@actualizar',
        'as' => 'actualizar_logro'
    ]);

    


}); 