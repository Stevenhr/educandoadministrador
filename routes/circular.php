<?php

Route::group(['prefix' => 'circular', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Circular\\Controllers\\";

    Route::get('/inicio-circular', [
        'uses' => $controller.'CircularController@index',
        'as' => 'inicio_circular'
    ]);

    Route::post('/crear-circular', [
        'uses' => $controller.'CircularController@store',
        'as' => 'crear_circular'
    ]);

    Route::post('/mostrar-circular', [
        'uses' => $controller.'CircularController@viewCirculares',
        'as' => 'mostrar_circular'
    ]);

}); 