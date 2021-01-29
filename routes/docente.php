<?php

// Gestor de Docente
Route::group(['namespace' => '\Modulos\Docente\Controllers', 'prefix' => 'docente' ], function (){
        
    Route::resource('/index', 'DocenteController');

});