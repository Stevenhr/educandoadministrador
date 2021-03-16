<?php

Route::group(['prefix' => 'sedimo', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Sedimo\\Controllers\\";


    // vista sedimo director
    Route::get('/inicio-sedimo-director', [
        'uses' => $controller.'SedimoController@inicio_sedimo_director',
        'as' => 'inicio_sedimo_director'
    ]);
    Route::post('/sedimo-estudiantes-grupo', [
        'uses' => $controller.'SedimoController@obtener_tabla_sedimo_director',
        'as' => 'sedimo_estudiantes_grupo'
    ]);
     Route::post('/guardar-calificacion-estudiante', [
      	'uses' => $controller.'SedimoController@guardar_calificaciones_estudiantes',
        'as' => 'guardar_calificacion_estudiante'
        
    ]);
     
    //vista sedimo acudiente
    Route::get('/inicio-sedimo-acudiente', [
        'uses' => $controller.'SedimoController@inicio_sedimo_acudiente',
        'as' => 'inicio_sedimo_acudiente'
    ]);
    Route::get('/sedimo-estudiantes-acudiente', [
        'uses' => $controller.'SedimoController@obtener_tabla_sedimo_acudiente',
        'as' => 'sedimo_estudiantes_acudiente'
    ]);

    Route::get('/confirmarVisualizacionSedimo/{id}', [
        'uses' => $controller.'SedimoController@confirmarVisualizacionAcudiente',
        'as' => 'confirmarvisualizacion'
    ]);

    //vista informe sedimo
    Route::get('/informe-sedimo', [
        'uses' => $controller.'SedimoController@inicio_informe_sedimo',
        'as' => 'informe_sedimo'
    ]);

     Route::post('/obtener-tabla-informe-sedimo', [
        'uses' => $controller.'SedimoController@obtener_tabla_informe',
        'as' => 'obtener_tabla_informe_sedimo'
    ]);

     Route::post('/obtener-tabla-sedimos', [
        'uses' => $controller.'SedimoController@obtener_tabla_sedimos_informe',
        'as' => 'obtener_tabla_sedimos'
    ]);


    //vista sedimo estudiante
    Route::get('/inicio-sedimo-estudiante', [
        'uses' => $controller.'SedimoController@inicio_sedimo_estudiante',
        'as' => 'inicio_sedimo_estudiante'
    ]);

    Route::get('/sedimos-estudiante', [
        'uses' => $controller.'SedimoController@obtener_tabla_sedimo_estudiante',
        'as' => 'sedimos_estudiante'
    ]);


}); ; 