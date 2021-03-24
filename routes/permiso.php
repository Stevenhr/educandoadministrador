<?php

Route::group(['prefix' => 'permiso-inasistencia', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Permiso\\Controllers\\";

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
    


}); 