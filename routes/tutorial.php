<?php

Route::group(['prefix' => 'tutorial', 'middleware' => 'auth'], function (){

    Route::group(['namespace' => '\Modulos\Tutorial\Controllers', 'prefix' => 'academico' ], function (){
        Route::get('/index', [
            'uses' => 'TutorialController@index',
            'as' => 'index_tutorial'
        ]);
    });

    Route::group(['namespace' => '\Modulos\Tutorial\Controllers', 'prefix' => 'estudiantil' ], function (){
        Route::get('/index-estudiantil', [
            'uses' => 'TutorialController@indexEstudiantil',
            'as' => 'index_estudiantil'
        ]);
    });

});