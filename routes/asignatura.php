<?php

Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Asignatura\\Controllers\\";

    Route::resource('asignaturas', $controller.'AsignaturaController');

    Route::post('/crear-asignatura', [
        'uses' => $controller.'AsignaturaController@crearAsignatura',
        'as' => 'crear_asignatura'
    ]);

}); 