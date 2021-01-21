<?php

Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\GruposAcademicos\\Controllers\\";

    Route::resource('grupos-academicos', $controller.'GruposAcademicosController');   
    
    Route::get('/data_grupos', [
        'uses' => $controller.'GruposAcademicosController@obtenerDataGrupos',
        'as' => 'table_grupos'
    ]);

    Route::post('/crear-grupo', [
        'uses' => $controller.'GruposAcademicosController@crearGrupoAcademico',
        'as' => 'crear_grupo'
    ]);

    Route::get('/vinculacion_grupos', [
        'uses' => $controller.'GruposAcademicosController@indexGruposEstudiantes',
        'as' => 'vinculacion_grupos'
    ]);

    Route::post('service/obtener-grupos', [
        'uses' => $controller.'GruposAcademicosController@obtener_grupos',
        'as' =>   'obtener_grupos'
    ]);

    Route::post('/store-tipo-actividad', [
        'as' => 'estudiantes.show',
        'uses' => $controller.'GruposAcademicosController@show'
    ]);

    Route::post('/asignar-g', [
        'as' => 'asignar_g',
        'uses' => $controller.'GruposAcademicosController@asignar_grupo'
    ]);
     Route::post('/asignar-grupo', [
        'as' => 'asignar_grupo',
        'uses' => $controller.'GruposAcademicosController@asignar_grupo'
    ]);


}); 