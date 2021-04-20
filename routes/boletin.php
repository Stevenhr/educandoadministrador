<?php
    	
    Route::group(['middleware' => 'auth'], function(){

        $controller = "\\App\\Modulos\\Boletin\\Controllers\\";

        Route::get('/listado-estudiantes-boletines', [
            'uses' => $controller.'BoletinController@index',
            'as' => 'listado_estudiantes_boletines'
        ]);

        Route::get('/obtener-tabla-boletin', [
            'uses' => $controller.'BoletinController@obtener_tabla_boletin',
            'as' => 'obtener_tabla_boletin'
        ]);

        Route::get('/generar-boletin/{id}/{periodo}', [
            'uses' => $controller.'BoletinController@boletinPdf',
            'as' => 'generar_boletin'
        ]);

    });     