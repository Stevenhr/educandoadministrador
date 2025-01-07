<?php

// Gestor de Docente
Route::group(['namespace' => '\Modulos\Docente\Controllers', 'prefix' => 'docente' ], function (){
        
    Route::resource('/index', 'DocenteController');
    Route::post('/data-asignaturas-grupo', [
        'uses' => 'DocenteController@data_asignaturas_grupo',
        'as' => 'data_asignaturas_grupo'
    ]);
    Route::post('/data-evidencia-trabajo', [
        'uses' => 'DocenteController@data_evidencia',
        'as' => 'data_evidencia'
    ]);

    Route::post('/data-sin-evidencia-trabajo', [
        'uses' => 'DocenteController@data_sin_evidencia',
        'as' => 'data_sin_evidencia'
    ]);

    Route::post('/guardar-nota', [
        'uses' => 'DocenteController@guardar_nota',
        'as' => 'guardar_nota'
    ]);

    Route::post('/guardar-nota-sin-evidencia', [
        'uses' => 'DocenteController@guardar_nota_sin_evidencia',
        'as' => 'guardar_nota_sin_evidencia'
    ]);

    Route::post('/guardar-notas-bulk', [
        'uses' => 'DocenteController@guardarNotasBulk',
        'as' => 'guardar_notas_bulk'
    ]);

    Route::post('/guardar-observacion', [
        'uses' => 'DocenteController@guardar_observacion',
        'as' => 'guardar_observacion'
    ]);

    Route::post('/guardar-observacion-sin-evidencia', [
        'uses' => 'DocenteController@guardar_observacion_sin_evidencia',
        'as' => 'guardar_observacion_sin_evidencia'
    ]);

    Route::get('/desarrolloAcademico', [
        'uses' => 'DocenteController@desarrolloAcademico',
        'as' => 'desarrolloAcademico'
    ]);

    Route::post('/desarrolloAcademico/create', [
        'uses' => 'DocenteController@createDesarrolloAcademico',
        'as' => 'create_desarrollo'
    ]);

    Route::post('/obtenerTablaRegistros', [
        'uses' => 'DocenteController@obtenerRegistros',
        'as' => 'obtener_tabla_registros'
    ]);

    Route::get('/eliminarRegistro/{idRegistro}', [
        'uses' => 'DocenteController@eliminarRegistros',
        'as' => 'eliminarRegistros'
    ]);

    Route::get('/editarRegistro/{idRegistro}', [
        'uses' => 'DocenteController@editarRegistros',
        'as' => 'editarRegistros'
    ]);

});