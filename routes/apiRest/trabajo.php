<?php


Route::group(['prefix' => 'educando'], function(){
  
  $controller = "EducandoApi\Controllers";

  Route::group(['namespace' => $controller, 'prefix' => 'trabajo' ], function (){
      
    Route::get('/obtenertrabajos/{vigencia}', [
      'as' => 'api.obtenertrabajos',
      'uses' => 'TrabajoApiController@obtener_trabajos_vigencia'
    ]);

  });  
}); 
