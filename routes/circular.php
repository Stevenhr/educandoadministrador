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

    Route::get('/inicio-circular-user', [
        'uses' => $controller.'CircularController@indexUsers',
        'as' => 'inicio_circular_users'
    ]);

    Route::get('/eliminarCircular/{id}', [
         'uses' => $controller.'CircularController@eliminar',
        'as' => 'eliminarcircular'
    ]);

    Route::get('/obtenerCircularModificar/{id}', [
        'uses' => $controller.'CircularController@edit',
        'as' => 'obtenercircularmodificar'
    ]);

    Route::post('/actualizar-circular', [
        'uses' => $controller.'CircularController@actualizar',
        'as' => 'actualizar_circular'
    ]);
}); 