<?php

Route::group(['prefix' => 'asistencia', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Asistencia\\Controllers\\";



    Route::get('/asistencia-clase', [
        'uses' => $controller.'AsistenciaController@inicio_asistencia_clase',
        'as' => 'asistencia_clase'
    ]);

    Route::get('/obtener-asignaturas-grupo/{idGrupo}/{idDocente}', [
        'uses' => $controller.'AsistenciaController@obtener_asignaturas_por_grupo',
        'as' => 'obtener_asignaturas_grupo'
    ]);

   	Route::get('/obtener-tabla-listar-grupo-asignatura', [
        'uses' => $controller.'AsistenciaController@obtener_tabla',
        'as' => 'obtener_tabla_listar_grupo_asignatura'
    ]);

   	Route::get('/obtener-tabla-listar-grupo-estudiantes', [
        'uses' => $controller.'AsistenciaController@obtener_tabla_estudiantes',
        'as' => 'obtener_tabla_listar_grupo_estudiantes'
    ]);

    Route::post('/asignar-inasistencia-estudiante', [
      	'uses' => $controller.'AsistenciaController@asignar_inasistencia',
        'as' => 'asignar_inasistencia_estudiante'
        
    ]);

    // inasistencias perfil estudiante
    Route::get('/inasistencia-estudiante', [
        'uses' => $controller.'AsistenciaController@inicio_inasistencias_estudiante',
        'as' => 'inasistencia_estudiante'
    ]);

    Route::get('/eliminarInasistencia/{id}/{asig}/{fech}', [
        'uses' => $controller.'AsistenciaController@eliminarInasistencia',
        'as' => 'eliminar_inasistencia'
    ]);

    Route::post('/consultar_horario', [
        'uses' => $controller.'AsistenciaController@consultar_horario',
        'as' => 'consultar_horario'
      
    ]);

    Route::get('/reporte-inasistencias', [
        'uses' => $controller.'AsistenciaController@reporteInasistencias',
        'as' => 'reporte_inasistencias'
    ]);

    Route::post('/tabla-solicitudes-permisos', [
        'uses' => $controller.'AsistenciaController@obtenerTablaSolicitudes',
        'as' => 'tabla_solicitudes_permisos'
    ]);

}); 