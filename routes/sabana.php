<?php

Route::group(['prefix' => 'sabana_notas', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Sabana\\Controllers\\";

    Route::get('/calificaciones', [
        'uses' => $controller.'SabanaController@index',
        'as' => 'sabana_notas'
    ]);

    Route::post('/descarga-planilla',[
        'uses' => $controller.'SabanaController@store',
        'as'=>'descarga_planilla'
    ]);

});         