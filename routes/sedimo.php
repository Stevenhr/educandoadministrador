<?php

Route::group(['prefix' => 'sedimo', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Sedimo\\Controllers\\";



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
    Route::get('/inicio-sedimo-acudiente', [
        'uses' => $controller.'SedimoController@inicio_sedimo_acudiente',
        'as' => 'inicio_sedimo_acudiente'
    ]);
    Route::post('/sedimo-estudiantes-acudiente', [
        'uses' => $controller.'SedimoController@obtener_tabla_sedimo_acudiente',
        'as' => 'sedimo_estudiantes_acudiente'
    ]);

    Route::get('/confirmarVisualizacionSedimo/{id}', [
        'uses' => $controller.'SedimoController@confirmarVisualizacionAcudiente',
        'as' => 'confirmarvisualizacion'
    ]);




}); ; 