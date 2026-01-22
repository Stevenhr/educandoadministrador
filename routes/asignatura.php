<?php

Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Asignatura\\Controllers\\";

    Route::resource('asignaturas', $controller.'AsignaturaController');

    Route::post('/crear-asignatura', [
        'uses' => $controller.'AsignaturaController@crearAsignatura',
        'as' => 'crear_asignatura'
    ]);

    Route::post('/obtenerTablaAsignaturasAreas', [
        'uses' => $controller.'AsignaturaController@obtener_tabla_asignaturas_areas',
        'as' => 'obtener_tabla_asignaturas_areas'
    ]);

    Route::get('/eliminarGestionAsignaturas/{id}', [
        'uses' => $controller.'AsignaturaController@destroy',
        'as' => 'eliminargestionasignaturas'
    ]);
    
    Route::get('/obtenerGestionAsignaturas/{id}', [
        'uses' => $controller.'AsignaturaController@edit',
        'as' => 'obtenergestionasignaturas'
    ]);

    Route::put('/save/{id}', [
        'uses' => $controller.'AsignaturaController@update',
        'as' => 'save_asignatura'
    ]);


    //Vinculacion asignaturas grado
    Route::get('/vinculacion-asignaturas-grado', [
        'uses' => $controller.'AsignaturaController@inicio_vinculacion',
        'as' => 'vinculacion_asignaturas_grado'
    ]);

     Route::post('/obtener-tabla-asignaturas', [
        'uses' => $controller.'AsignaturaController@obtener_tabla',
        'as' => 'obtener_tabla_asignaturas'
    ]);

      Route::post('/asignar-asignaturas', [
      	'uses' => $controller.'AsignaturaController@asignar_asignatura',
        'as' => 'asignar_asignaturas'
        
    ]);
     Route::get('/eliminarasignaturaGrado/{idGrado}/{idAsignatura}', [
       'uses' => $controller.'AsignaturaController@eliminar_asignatura_grado',
        'as' => 'eliminarasignaturaGrado'
    ]);


    //Vinculacion asignaturas docente
    Route::get('/vinculacion-asignaturas-docente', [
        'uses' => $controller.'AsignaturaController@inicio_vinculacion_docente',
        'as' => 'vinculacion_asignaturas_grado'
    ]);

    Route::post('/obtener-grupos', [
        'uses' => $controller.'AsignaturaController@api_grupos',
        'as' => 'api_grupos'
    ]);

    Route::post('/obtener-asignaturas-grado', [
        'uses' => $controller.'AsignaturaController@api_asignaturas_grado',
        'as' => 'api_asignaturas_grado'
    ]);

    Route::get('/obtener-asignaturas-grupo', [
        'uses' => $controller.'AsignaturaController@obtener_tabla_asignaturas_grupo',
        'as' => 'obtener_tabla_asignaturas_grupo'
    ]);

    Route::post('/asignar-asignaturas-docente-grupo', [
        'uses' => $controller.'AsignaturaController@asignar_asignaturas_docente_grupo',
        'as' => 'asignar_asignaturas_docente_grupo'        
    ]);

    Route::get('/eliminarAsignaturaDocente/{id}', [
         'uses' => $controller.'AsignaturaController@eliminarAsignaturaDocente',
        'as' => '/eliminar_Asignatura_Docente'
    ]);

    //Mis asignaturas
    Route::get('/mis-asignaturas/p1', [
        'uses' => $controller.'AsignaturaController@inicio_mis_asignaturas_p1',
        'as' => 'mis_asignaturas_p1'
    ]);
    Route::get('/mis-asignaturas/p2', [
        'uses' => $controller.'AsignaturaController@inicio_mis_asignaturas_p2',
        'as' => 'mis_asignaturas_p2'
    ]);
    Route::get('/mis-asignaturas/p3', [
        'uses' => $controller.'AsignaturaController@inicio_mis_asignaturas_p3',
        'as' => 'mis_asignaturas_p3'
    ]);
    Route::get('/mis-asignaturas/p4', [
        'uses' => $controller.'AsignaturaController@inicio_mis_asignaturas_p4',
        'as' => 'mis_asignaturas_p4'
    ]);

    Route::post('/trabajos_estudiante', [
        'uses' => $controller.'AsignaturaController@trabajos_estudiante',
        'as' => 'mis_trabajos_estudiante'
    ]);

    Route::post('/guardar-trabajo', [
        'uses' => $controller.'AsignaturaController@guardar_trabajo_solucion',
        'as' => 'guardar_trabajo_solucion'
    ]);

    Route::get('/asignatura_nota', [
        'uses' => $controller.'AsignaturaController@asignatura_nota',
        'as' => 'asignatura_nota'
    ]);

    Route::get('/asignatura_nota_periodo', [
        'uses' => $controller.'AsignaturaController@asignatura_nota_periodo',
        'as' => 'asignatura_nota_periodo'
    ]);

    Route::get('/asignatura-nota-estudiante', [
        'uses' => $controller.'AsignaturaController@asignatura_nota_estudiante',
        'as' => 'asignatura_nota_estudiante'
    ]);

    Route::get('/mis-contenidos', [
        'uses' => $controller.'AsignaturaController@mis_contenidos',
        'as' => 'mis_contenidos'
    ]);

    Route::post('/data-contenidos', [
        'uses' => $controller.'AsignaturaController@data_contenidos',
        'as' => 'data_contenidos'
    ]);

    Route::post('/mostrar-notas-asignatura', [
        'uses' => $controller.'AsignaturaController@mostrar_notas_asignatura',
        'as' => 'mostrar_notas_asignatura'
    ]);

    Route::post('/mostrar-notas-asignatura-periodo-redis', [
        'uses' => $controller.'AsignaturaController@mostrar_notas_asignatura_redis',
        'as' => 'mostrar_notas_asignatura_periodo_redis'
    ]);

    Route::post('/mostrar-notas-asignatura-redis', [
        'uses' => $controller.'AsignaturaController@mostrar_notas_asignatura_redis',
        'as' => 'mostrar_notas_asignatura_redis'
    ]);

}); 