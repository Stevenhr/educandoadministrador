<?php

use App\Modulos\Concepto\Controllers\ConceptosController;

Route::group(['prefix' => 'concepto', 'middleware' => 'auth'], function () {

    Route::get('/indexGestion', 
        'Modulos\Concepto\Controllers\ConceptosController@index'
    )->name('conceptos.index');

    Route::get('/crear', 
        'Modulos\Concepto\Controllers\ConceptosController@create'
    )->name('conceptos.create');

    Route::post('/', 
        'Modulos\Concepto\Controllers\ConceptosController@store'
    )->name('conceptos.store');

    Route::get('/{id}/editar', 
        'Modulos\Concepto\Controllers\ConceptosController@edit'
    )->name('conceptos.edit');

    Route::put('/{id}', 
        'Modulos\Concepto\Controllers\ConceptosController@update'
    )->name('conceptos.update');

    Route::delete('/{id}', 
        'Modulos\Concepto\Controllers\ConceptosController@destroy'
    )->name('conceptos.destroy');

    Route::get('/datatable', 
        'Modulos\Concepto\Controllers\ConceptosController@datatable'
        )->name('conceptos.datatable');
    
    Route::get('conceptos/{concepto}/configurar', 
        'Modulos\Concepto\Controllers\ConceptosController@configurar'
        )->name('conceptos.configurar');

    Route::post('conceptos/{id}/asignar-items', 
        'Modulos\Concepto\Controllers\ConceptosController@asignarItems'
        )->name('conceptos.asignarItems');
    
    Route::post('conceptos/{concepto}/items',
        'Modulos\Concepto\Controllers\ConceptosController@storeItem'
        )->name('conceptos.items.store');

    Route::post('conceptos/{concepto}/valores', 
        'Modulos\Concepto\Controllers\ConceptosController@storeValor'
        )->name('conceptos.valores.store');

});

 
