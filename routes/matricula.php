<?php

Route::group(['prefix' => 'matricula', 'middleware' => 'auth'], function()
{
   
    Route::get('/index', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@inicio',
        'as' => 'costos_municipios'
    ]);

});