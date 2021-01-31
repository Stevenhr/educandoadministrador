<?php

Route::group(['prefix' => 'horario', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Horario\\Controllers\\";

    Route::resource('horarios', $controller.'HorarioController');

}); 