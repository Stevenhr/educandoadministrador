<?php

Route::group(['prefix' => 'sabana-notas', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Sabana\\Controllers\\";

    Route::get('/calificaciones', [
        'uses' => $controller.'SabanaController@index',
        'as' => 'sabana_notas'
    ]);

});         