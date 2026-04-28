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

    Route::get('/inicio-comunicado_acud', [
        'uses' => $controller.'ComunicadoController@indexAcudientes',
        'as' => 'inicio_comunicado_acud'
    ]);

    Route::post('/crear-comunicado_acu', [
        'uses' => $controller.'ComunicadoController@storeComunicado',
        'as' => 'crear_comunicado_acu'
    ]);

    Route::post('/obtener-docentes', [
        'uses' => $controller.'ComunicadoController@api_docentes',
        'as' => 'api_docentes'
    ]);

    Route::get('/mis-comunicados', [
        'uses' => $controller.'ComunicadoController@mis_comunicados',
        'as' => 'mis_comunicados'
    ]);

    Route::get('/eliminarComunicado/{id}', [
        'uses' => $controller.'ComunicadoController@eliminar',
        'as' => 'eliminar_comunicado'
    ]);

    Route::post('/actualizarComunicado/{id}', [
        'uses' => $controller.'ComunicadoController@update',
        'as' => 'actualizar_comunicado'
    ]);

}); 