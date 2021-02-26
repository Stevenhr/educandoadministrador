<?php

Route::group(['prefix' => 'circular', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Comunicado\\Controllers\\";

    Route::get('/inicio-circular', [
        'uses' => $controller.'CircularController@index',
        'as' => 'inicio_circular'
    ]);

}); 