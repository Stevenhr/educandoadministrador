<?php

// Gestor de Trabajo
Route::group(['namespace' => '\Modulos\Trabajo\Controllers', 'prefix' => 'trabajo' ], function (){

    Route::get('/trabajos', [
        'uses' =>'TrabajoController@index',
        'as' => 'trabajos_index'
    ]);

    Route::get('/trabajos/paremetros', [
        'uses' =>'TrabajoController@obtener_Parametros',
        'as' => 'trabajos_obtener'
    ]);
    Route::post('/guardar-trabajo', [
        'uses' => 'TrabajoController@guardar_trabajo',
        'as' => 'guardar_trabajo'
    ]);
    Route::post('/guardar-trabajo-general', [
        'uses' => 'TrabajoController@guardar_trabajo_general',
        'as' => 'guardar_trabajo_general'
    ]);

    Route::get('/delete_trabajo/{id}', [
        'uses' => 'TrabajoController@delete_trabajo',
        'as' => 'delete_trabajo'
    ]);

    Route::post('/guardar-permiso-trabajo', [
        'uses' => 'TrabajoController@guardar_permiso_trabajo',
        'as' => 'guardar_permiso_trabajo'
    ]);

    Route::get('/info_trabajo/{id}', [
        'uses' => 'TrabajoController@info_trabajo',
        'as' => 'info_trabajo'
    ]);

    Route::get('/info_trabajo_editar/{id}', [
        'uses' => 'TrabajoController@info_trabajo_editar',
        'as' => 'info_trabajo_editar'
    ]);
    Route::get('/obtener-estudiantes', [  
        'uses' => 'TrabajoController@obtenerEstudiantes' ,
        'as' => 'obtener-estudiantes' 
    ]);

    Route::post('/grupos-adicionales', [
        'uses' => 'TrabajoController@grupos_adicionales',
        'as' => 'grupos_adicionales'
    ]);

//Gestor de archivos

    Route::get('/gestor-archivos', [
        'uses' => 'TrabajoController@inicio_gestor_archivos',
        'as' => 'gestor_archivos'
    ]);

    Route::post('/obtener-grupos', [  
        'uses' =>'TrabajoController@obtener_grupos' ,
        'as' => 'obtener_grupos' 
    ]); 

    Route::post('/obtener-tabla-gestor-archivos', [
        'uses' => 'TrabajoController@obtener_tabla_gestor_archivos',
        'as' => 'obtener_tabla_gestor_archivos'
    ]);


    Route::get('/eliminar-archivos-notas', [  
        'uses' =>'TrabajoController@eliminar_archivos_notas' ,
        'as' => 'eliminar_archivos_notas' 
    ]); 

    Route::post('/guardar-notificacion-trabajo', [
        'uses' => 'TrabajoController@guardar_notificacion_trabajo',
        'as' => 'guardar_notificacion_trabajo'
    ]);


});