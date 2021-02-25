<?php

Route::group(['prefix' => 'horario', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Horario\\Controllers\\";

    Route::resource('horarios', $controller.'HorarioController');

    Route::post('/obtenerTabla', [
        'uses' => $controller.'HorarioController@data',
        'as' => 'obtener_tabla_horarios'
    ]);

    Route::get('/eliminarHorario/{idHorario}', [
        'uses' => $controller.'HorarioController@eliminarHorario',
         'as' => 'eliminarHorario'
     ]);

     Route::get('/mi-horario', [
        'uses' => $controller.'HorarioController@miHorario',
         'as' => 'miHorario'
     ]);

     Route::post('/obtenerMiHorarioTabla', [
        'uses' => $controller.'HorarioController@obtenerMiHorarioTabla',
        'as' => 'obtener_tabla_mi_horario'
    ]);

    Route::get('/editarHorario/{idHorario}', [
        'uses' => $controller.'HorarioController@editarHorario',
         'as' => 'editarHorario'
     ]);

     Route::get('/mi-horario-grupo/{id}', [
        'uses' => $controller.'HorarioController@miHorarioGrupo',
         'as' => 'miHorarioGrupo'
     ]);

    
    Route::post('/obtenerMiHorarioGrupo', [
        'uses' => $controller.'HorarioController@obtenerMiHorarioGrupo',
        'as' => 'obtener_tabla_mi_horario_grupo'
    ]);

}); 