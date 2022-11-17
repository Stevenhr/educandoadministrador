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

        Route::get('/generar-boletin/{id}/{periodo}/{vigencia}', [
            'uses' => $controller.'BoletinController@boletinPdf',
            'as' => 'generar_boletin'
        ]);

        Route::get('/generar-boletin-online/{id}/{periodo}/{vigencia}', [
            'uses' => $controller.'BoletinController@boletinPdfOnline',
            'as' => 'generar_boletin_online'
        ]);

        Route::get('/observaciones-boletines', [
            'uses' => $controller.'BoletinController@observacionesEstudiantes',
            'as' => 'observacion_boletin'
        ]);

        Route::post('/create-observacion-boletin', [
            'uses' => $controller.'BoletinController@createObservacionBoletin',
            'as' => 'create_observacion_boletin'
        ]);

        Route::post('/obtenerTablaObserBol', [
            'uses' => $controller.'BoletinController@tableObservacionBoletin',
            'as' => 'obtener_tabla_observaciones_bole'
        ]);

        Route::get('/eliminarObservacionBoletin/{idObservacion}', [
            'uses' => $controller.'BoletinController@eliminarObservacionBoletin',
             'as' => 'eliminarObservacionBoletin'
        ]);

        Route::get('/editarObservacionBol/{idObservacion}', [
            'uses' => $controller.'BoletinController@editarObservacionBoletin',
             'as' => 'editarObservacionBoletin'
        ]);

        
        //Puestos Boletin
        Route::get('/listado-estudiantes-puesto', [
            'uses' => $controller.'BoletinController@index_puesto',
            'as' => 'listado_estudiantes_puesto'
        ]);


        Route::get('/obtener-tabla-puesto', [
            'uses' => $controller.'BoletinController@obtener_tabla_puesto',
            'as' => 'obtener_tabla_puesto'
        ]);

        Route::post('/actualizar-notas-puesto', [
            'uses' => $controller.'BoletinController@actualizar_notas_puesto',
            'as' => 'actualizar_notas_puesto'
        ]);

        Route::post('/actualizar-notas-estudiante', [
            'uses' => $controller.'BoletinController@actualizar_notas_estudiante',
            'as' => 'actualizar_notas_estudiante'
        ]);

        Route::get('/prueba-job', [
            'uses' => $controller.'BoletinController@prueba_job',
            'as' => 'prueba-job'
        ]);

        Route::post('/actualizar-notas-puesto-job', [
            'uses' => $controller.'BoletinController@actualizar_notas_puesto_job',
            'as' => 'actualizar_notas_puesto_job'
        ]);

        Route::get('/generar_boletin_final/{id}/{periodo}/{vigencia}', [
            'uses' => $controller.'BoletinController@boletinPdfFinal',
            'as' => 'generar_boletin_final'
        ]);

        Route::get('/generar_boletin_online_final/{id}/{periodo}/{vigencia}', [
            'uses' => $controller.'BoletinController@boletinPdfOnlineFinal',
            'as' => 'generar_boletin_online_final'
        ]);

    });     