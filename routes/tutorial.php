<?php

Route::group(['prefix' => 'tutorial', 'middleware' => 'auth'], function (){

    $controller = "\\App\\Modulos\\Tutorial\\Controllers\\";

    Route::resource('videos', $controller.'TutorialController');

});