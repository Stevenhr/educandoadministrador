<?php

Route::group(['prefix' => 'matricula', 'middleware' => 'auth'], function()
{
   
    Route::get('/index/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@inicio',
        'as' => 'index_matricula'
    ]);
    
    Route::get('/vincular-matricula', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@vincularMatricula',
        'as' => 'vincular-matricula'
    ]);

    Route::post('/index/servicio/registroImg', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@registroImg',
        'as' => 'registro_img'
    ]);

});