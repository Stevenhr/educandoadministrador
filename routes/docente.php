<?php

// Gestor de Docente
Route::group(['namespace' => '\Modulos\Docente\Controllers', 'prefix' => 'docente' ], function (){
        
    Route::resource('/index', 'DocenteController');
    Route::post('/data-asignaturas-grupo', [
        'uses' => 'DocenteController@data_asignaturas_grupo',
        'as' => 'data_asignaturas_grupo'
    ]);

});