<?php

Route::group(['prefix' => 'reporte', 'middleware' => 'auth'], function()
{
	 $controller = "\\App\\Modulos\\Reporte\\Controllers\\";
    // Gestor de facturación
    Route::group(['namespace' => '\Modulos\Reporte\Controllers', 'prefix' => 'notas' ], function (){
        
        Route::resource('/index', 'ReporteController');

        Route::get('/reporte-notas-periodo', [
          'uses' => 'ReporteController@inicioNotasPeriodo',
          'as' => 'reporte-notas-periodo'
        ]);

        Route::post('/get-notas-periodo', [
            'uses' => 'ReporteController@getNotasPeriodo',
            'as' => 'get_notas_periodo'
        ]);

    });

    // Reporte Planillas de calificaciones
    Route::get('/reporte-planilla-calificaciones', [
        'uses' => $controller.'ReporteController@inicio_reporte_planillaCalificaciones',
        'as' => 'reporte_planilla_calificaciones'
    ]);

    Route::post('xls_rpte_calificaciones', [
        'uses' => $controller . 'ReporteController@exportar_planilla_calificaciones',
        'as' => 'xls_rpte_calificaciones'
    ]);


    Route::get('/obtener-modulos/{id}', [
        'uses' => $controller.'ReporteController@obtenerModulosPeriodo',
        'as' => 'obtener-modulos'
    ]);

    // Reporte Docentes por vigencia
    Route::get('/reporte-docentes-vigencia', [
        'uses' => $controller.'ReporteController@inicio_reporte_docenteVigencia',
        'as' => 'reporte_docentes_vigencia'
    ]);

    Route::post('docentes-vigencia', [
        'uses' => $controller . 'ReporteController@retornar_docentes_vigencia',
        'as' => 'docentes_vigencia'
    ]);

    Route::get('/rendimiento', [
      'uses' => $controller.'ReporteController@inicio_rendimiento',
      'as' => 'inicio_rendimiento'
    ]);

    Route::get('/indicadoresReporte', [
        'uses' => $controller.'ReporteController@indicadoresReporte',
        'as' => 'inicio_reporte_indicadores'
    ]);

    Route::post('/obtener_tabla_informe_indicadores', [
        'uses' => $controller.'ReporteController@obtener_tabla_indicadores',
        'as' => 'obtener_tabla_informe_indicadores'
    ]);

});
 
