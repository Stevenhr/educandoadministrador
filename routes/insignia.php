<?php

Route::group(['prefix' => 'insignia', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Insignia\\Controllers\\";



    //Insignias Docente (Asignar insignias)
    Route::get('/insignias-clase', [
        'uses' => $controller.'InsigniaController@inicio_insignias_docente',
        'as' => 'insignias_clase'
    ]);

    Route::get('/obtener-tabla-estudiantes-insignia', [
        'uses' => $controller.'InsigniaController@obtener_tabla_estudiantes',
        'as' => 'obtener_tabla_estudiantes_insignia'
    ]);

    Route::post('/asignar-insignias-estudiante', [
        'uses' => $controller.'InsigniaController@asignar_insignias',
        'as' => 'asignar_insignias_estudiante'
        
    ]);

    //Insignias estudiante (Mis insignias)
    Route::get('/insignias-estudiante', [
        'uses' => $controller.'InsigniaController@inicio_insignias_estudiante',
        'as' => 'insignias_estudiante'
    ]);

    Route::get('/obtener-tabla-listar-docentes-insignias', [
        'uses' => $controller.'InsigniaController@obtener_tabla_docentes',
        'as' => 'obtener_tabla_listar_docentes_insignias'
    ]);

    //vista informe insignias
    Route::get('/informe-insignias', [
        'uses' => $controller.'InsigniaController@inicio_informe_insignias',
        'as' => 'informe_insignias'
    ]);

    Route::post('/obtener-tabla-informe-insignias', [
        'uses' => $controller.'InsigniaController@obtener_tabla_informe',
        'as' => 'obtener_tabla_informe_insignias'
    ]);

    Route::post('/obtener-tabla-insignias', [
        'uses' => $controller.'InsigniaController@obtener_tabla_insignias_informe',
        'as' => 'obtener_tabla_insignias'
    ]);


}); 