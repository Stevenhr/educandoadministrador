<?php

Route::group(['prefix' => 'comunicado', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Comunicado\\Controllers\\";

    Route::get('/inicio-comunicado', [
        'uses' => $controller.'ComunicadoController@index',
        'as' => 'inicio_comunicado'
    ]);

}); 