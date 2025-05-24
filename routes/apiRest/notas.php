<?php
use App\EducandoApi\Controllers\NotasApiController;

Route::group(['prefix' => 'educando'], function(){
  
  $controller = "EducandoApi\Controllers";

  Route::group(['namespace' => $controller, 'prefix' => 'notas' ], function (){
      
    Route::get('/obtenernotasconsolidado/{vigencia}', [
      'as' => 'api.obtenernotasconsolidado',
      'uses' => 'NotasApiController@getReporteNotasConsolidadoVigencia'
    ]);

    Route::get('/consolidado-notas', [
      'as' => 'api.obtenernotasconsolidadoespecifico',
      'uses' => 'NotasApiController@getConsolidadoNotaEspecifico'
    ]);

    
  });  

}); 
