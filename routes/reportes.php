<?php

Route::group(['prefix' => 'reporte', 'middleware' => 'auth'], function()
{

    // Gestor de facturación
    Route::group(['namespace' => '\Modulos\Reporte\Controllers', 'prefix' => 'notas' ], function (){
        
        Route::resource('/index', 'ReportesController');

    });

});
 
