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

    Route::post('/guardar-nota', [
        'uses' => 'DocenteController@guardar_nota',
        'as' => 'guardar_nota'
    ]);

    Route::post('/guardar-observacion', [
        'uses' => 'DocenteController@guardar_observacion',
        'as' => 'guardar_observacion'
    ]);

});