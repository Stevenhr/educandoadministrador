<?php

// Gestor de Trabajo
Route::group(['namespace' => '\Modulos\Trabajo\Controllers', 'prefix' => 'trabajo' ], function (){
        
    Route::post('/guardar-trabajo', [
        'uses' => 'TrabajoController@guardar_trabajo',
        'as' => 'guardar_trabajo'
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

});