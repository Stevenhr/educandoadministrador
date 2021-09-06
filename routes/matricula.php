<?php
ini_set (' max_execution_time ', 3000);

Route::group(['prefix' => 'matricula', 'middleware' => 'auth'], function()
{
   
    Route::get('/index/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@inicio',
        'as' => 'index_matricula'
    ]);

    Route::get('/index2/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@inicio_consulta',
        'as' => 'index_matricula_consulta'
    ]);
    
    Route::get('/vincular-matricula', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@vincularMatricula',
        'as' => 'vincular-matricula'
    ]);

    Route::post('/index/servicio/registroImg', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@registroImg',
        'as' => 'registro_img'
    ]);

    Route::post('/crear-vincular-matricula', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@crearVincularMatricula',
        'as' => 'crear_vincular_matricula'
    ]);

    Route::get('/data_vinculacion_matriculas/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@obtenerVinculacion',
        'as' => 'table_vinculacion_matricula'
    ]);

    Route::resource('datosmatricula','\App\Modulos\Matricula\Controllers\MatriculaDatosController'); 

    Route::get('/index/servicio/obtener-municipios/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@api_municipios',
        'as' => 'api_municipios'
    ]);

    Route::get('/index/servicio/validar-estados/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@api_verificar_estado',
        'as' => 'api_verificar_estado'
    ]);

    Route::post('/index/servicio/registro_academico', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@registro_academico',
        'as' => 'registro_academico'
    ]);


    Route::get('/index/servicio/eliminar/academico/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@eliminar_academico',
        'as' => 'eliminar_academico'
    ]);

    Route::post('/index/servicio/registro_adicional', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@registro_informacion_adicional',
        'as' => 'registro_informacion_adicional'
    ]);

    Route::post('/index/servicio/upload_documentos', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@upload_documentos',
        'as' => 'upload_documentos'
    ]);

    Route::get('/ver/{archivo}/{disk}',[
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@ver_archivo',
        'as' => 'ver_archivo'
    ]);

    Route::get('/verurl/{archivo}/{disk}',[
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaDatosController@ver_url_archivo',
        'as' => 'ver_url_archivo'
    ]);


    Route::get('/index/servicio/revision-matricula/{id}', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@envioRevision',
        'as' => 'envioRevision'
    ]);

    Route::get('/aprobar-matricula', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@index_aprobacion_matricula',
        'as' => 'aprobar-matricula'
    ]);
    
    Route::post('/aprobacion-matricula', [
        'uses' =>'\App\Modulos\Matricula\Controllers\MatriculaController@aprobarMatricula',
        'as' => 'aprobacion-matricula'
    ]);

    Route::post('/service/registrarAprobacion/', [
        'uses' =>'\App\Modulos\Matricula\Controllers\MatriculaController@registro_aprobacion_matricula',
        'as' =>   'registro_aprobacion_matricula'
    ]);

    Route::post('pdf-matricula',[
        'uses'=>'\App\Modulos\Matricula\Controllers\MatriculaController@pdf_matricula',
        'as'=>'pdf-matricula'
    ]); 
    
    Route::get('/entrevistas', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@entrevistas',
        'as' => 'desarrollo-entrevistas-matricula'
    ]);

    Route::post('/tabla-entrevistas', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@dataEntrevistas',
        'as' => 'tabla_entrevistas'
    ]);

    Route::get('/entrevistasestado', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@entrevistas_estado',
        'as' => 'estado-entrevistas-matricula'
    ]);

    Route::post('/crear-entrevista', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@crearEntrevista',
        'as' => 'crear_entrevista'
    ]);

    Route::post('/obtener-entrevista', [
        'uses' => '\App\Modulos\Matricula\Controllers\MatriculaController@getEntrevista',
        'as' => 'get_entrevista'
    ]);

});

