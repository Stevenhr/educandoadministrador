<?php

Route::group(['prefix' => 'permiso-inasistencia', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Permiso\\Controllers\\";
    // Gestion permisos acudiente
    Route::get('/gestion-permisos', [
        'uses' => $controller.'PermisoController@inicio_gestion_permisos',
        'as' => 'gestion_permisos'
    ]);
    Route::post('/obtener-asignaturas-estudiante', [  
        'uses' => $controller .'PermisoController@obtenerAsignaturasEstudiante' ,
        'as' => 'obtener-asignaturas-estudiante' 
    ]); 
    Route::post('/enviar-solicitud', [
        'uses' => $controller.'PermisoController@crear',
        'as' => 'enviar_solicitud'
    ]);

    //visualizacion solicitudes permisos por el docente
    Route::get('/visualizacion-permisos-docente', [
        'uses' => $controller.'PermisoController@inicio_visualizacion_docente',
        'as' => 'visualizacion_permisos_docente'
    ]);
    Route::get('/permisos-solicitados', [
        'uses' => $controller.'PermisoController@obtener_tabla_permisos_solicitados',
        'as' => 'permisos_solicitados'
    ]);

     Route::get('/descargarEvidencia/{archivo}/{disk}',[
        'uses' => $controller.'PermisoController@descargar_archivo',
        'as' => 'descargar_evidencia'
    ]);
    
    Route::get('/visualizacion-permisos-aprobacion', [
        'uses' => $controller.'PermisoController@inicio_visualizacion_aprobacion',
        'as' => 'visualizacion_permisos_aprobacion'
    ]);
    
    Route::get('/aprobarInasistencia/{id}', [
        'uses' => $controller.'PermisoController@aprobarInasistencia',
        'as' => 'aprobar_inasistencia'
    ]);

    Route::get('/permisos-aprobacion', [
        'uses' => $controller.'PermisoController@obtener_tabla_permisos_aprobados',
        'as' => 'permisos_aprobacion'
    ]);

    Route::post('/save-observacion', [
        'uses' => $controller.'PermisoController@save_observacion',
        'as' => 'save_observacion'
    ]);

    Route::get('/rechazarInasistencia/{id}', [
        'uses' => $controller.'PermisoController@rechazarInasistencia',
        'as' => 'aprobar_inasistencia'
    ]);

    //Vista de acudientes para ver solicitudes de permisos rechazadas o aprobadas
    
    Route::get('/index-solicitudes', [
        'uses' => $controller.'PermisoController@indexSolicitudes',
        'as' => 'index_solicitudes'
    ]);

}); 