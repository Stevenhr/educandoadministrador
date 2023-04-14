<?php

Route::group(['prefix' => 'evaluacion', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\Evaluacion\\Controllers\\";

    Route::get('/gestor-evaluaciones', [
        'uses' => $controller.'EvalucionController@inicio_evaluacion',
        'as' => 'gestor_evaluaciones'
    ]);
    Route::post('/obtener-asignaturas-grupo', [  
        'uses' => $controller .'EvalucionController@obtenerAsignaturasGrupo' ,
        'as' => 'obtener-asignaturas-grupo' 
    ]); 
    Route::get('/obtener-trabajos', [  
        'uses' => $controller .'EvalucionController@obtenerTrabajos' ,
        'as' => 'obtener-trabajos' 
    ]); 

    Route::get('/obtener-trabajo-especifico', [  
        'uses' => $controller .'EvalucionController@obtenerTrabajoEspecifico' ,
        'as' => 'obtener-trabajo-especifico' 
    ]);

    Route::get('/eliminar-pregunta-especifico', [  
        'uses' => $controller .'EvalucionController@eliminarPreguntaEspecifico' ,
        'as' => 'eliminar-pregunta-especifico' 
    ]);

    Route::get('/obtener-tipos-pregunta', [
        'uses' => $controller.'EvalucionController@obtenerTiposPregunta',
        'as' => 'obtener_tipos_pregunta'
    ]);

    Route::post('/crear-evaluacion', [
        'uses' => $controller.'EvalucionController@crearEvaluacion',
        'as' => 'crear_evaluacion'
    ]); 

    Route::post('/registroImg', [
        'uses' =>  $controller.'EvalucionController@crearEvaluacion', 
        'as' => 'registro_img'
    ]);

 // evaluaciones estudiantes
    Route::get('/gestor-evaluacion-estudiantes', [
        'uses' => $controller.'EvalucionController@inicio_evaluacion_estudiante',
        'as' => 'gestor_evaluacion_estudiantes'
    ]);

    Route::post('/guardar-evaluacion-estudiante', [
        'uses' => $controller.'EvalucionController@guardarEvaluacionEstudiante',
        'as' => 'guardar_evaluacion_estudiante'
    ]);

    


}); 