<?php

Route::group(['prefix' => 'matricula', 'middleware' => 'auth'], function()
{
   
    Route::get('/index', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@inicio',
        'as' => 'costos_municipios'
    ]);
    
    Route::get('/vincular-matricula', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@vincularMatricula',
        'as' => 'vincular-matricula'
    ]);

});