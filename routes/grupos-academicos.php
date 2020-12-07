<?php

Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\GruposAcademicos\\Controllers\\";

    Route::resource('grupos-academicos', $controller.'GruposAcademicosController');   
    
    Route::get('/data_grupos', [
        'uses' => $controller.'GruposAcademicosController@obtenerDataGrupos',
        'as' => 'table_grupos'
    ]);
}); 