<?php

Route::group(['prefix' => 'tutorial', 'middleware' => 'auth'], function (){

    Route::group(['namespace' => '\Modulos\Tutorial\Controllers', 'prefix' => 'academico' ], function (){
        Route::get('/index', [
            'uses' => 'TutorialController@index',
            'as' => 'index_tutorial'
        ]);

        Route::get('/index-admin', [
            'uses' => 'TutorialController@indexAdmin',
            'as' => 'index_admin'
        ]);
    });

    Route::group(['namespace' => '\Modulos\Tutorial\Controllers', 'prefix' => 'estudiantil' ], function (){
        Route::get('/index-estudiantil', [
            'uses' => 'TutorialController@indexEstudiantil',
            'as' => 'index_estudiantil'
        ]);
        Route::get('/index-acudiente', [
            'uses' => 'TutorialController@indexAcudiente',
            'as' => 'index_acudiente'
        ]);
    });

});