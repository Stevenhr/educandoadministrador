<?php

Route::group(['middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\GruposAcademicos\\Controllers\\";

    Route::resource('grupos-academicos', $controller.'GruposAcademicosController');   
    
    Route::get('/data_grupos', [
        'uses' => $controller.'GruposAcademicosController@obtenerDataGrupos',
        'as' => 'table_grupos'
    ]);

    Route::post('/crear-grupo', [
        'uses' => $controller.'GruposAcademicosController@crearGrupoAcademico',
        'as' => 'crear_grupo'
    ]);

    Route::get('/vinculacion_grupos', [
        'uses' => $controller.'GruposAcademicosController@indexGruposEstudiantes',
        'as' => 'vinculacion_grupos'
    ]);

    Route::post('service/obtener-grupos', [
        'uses' => $controller.'GruposAcademicosController@obtener_grupos',
        'as' =>   'obtener_grupos'
    ]);

    Route::post('/store-tipo-actividad', [
        'as' => 'estudiantes.show',
        'uses' => $controller.'GruposAcademicosController@show'
    ]);

     Route::post('/asignar-grupo', [
        'as' => 'asignar_grupo',
        'uses' => $controller.'GruposAcademicosController@asignar_grupo'
    ]);
 // listado de estudintes por grupo
    Route::get('/listado-estudiantes-grupo', [
        'uses' => $controller.'GruposAcademicosController@listado_inicio',
        'as' => 'listado_estudiantes_grupo'
    ]);

    Route::post('/listar-grupos', [
        'as' => 'listar_grupos',
        'uses' => $controller.'GruposAcademicosController@obtener_grupos_por_grado'
    ]);

    Route::get('/obtener-grupos/{id}', [
        'uses' => $controller.'GruposAcademicosController@obtener_grupos_por_grado',
        'as' => 'obtener_grupos'
    ]);

    Route::get('/obtener-grupos-vigencia/{id}/{vigencia}', [
        'uses' => $controller.'GruposAcademicosController@obtener_grupos_por_grado_vigencia',
        'as' => 'obtener_grupos_vigencia'
    ]);

    Route::post('/obtener-tabla', [
        'uses' => $controller.'GruposAcademicosController@obtener_tabla',
        'as' => 'obtener_tabla_listar_grupo'
    ]);
     Route::get('/eliminarEstudianteGrupo/{id}', [
       'uses' => $controller.'GruposAcademicosController@eliminar',
        'as' => 'eliminarestudiantegrupo'
    ]);

    Route::get('/descargarImg/{id}', [
        'uses' => $controller.'GruposAcademicosController@descargarImg',
         'as' => 'descargarImg'
     ]);

     Route::post('/descarga-pdf',[
        'uses' => $controller.'GruposAcademicosController@pdf',
        'as'=>'descarga_pdf'
    ]);


}); 


Route::group(['prefix' => 'gestion', 'middleware' => 'auth'], function(){

    $controller = "\\App\\Modulos\\GruposAcademicos\\Controllers\\";

    Route::get('/cambio-estudiante-grupo', [
        'uses' => $controller.'GruposAcademicosController@indexCambioEstudiantesGrupos',
        'as' => 'cambio_estudiante_grupos'
    ]);

    Route::post('/store-tipo-actividad', [
        'as' => 'estudiantes.show.grupo',
        'uses' => $controller.'GruposAcademicosController@mostrarEstudianesGrupos'
    ]);

    Route::post('/cambiar-grupo', [
        'as' => 'cambiar_grupo',
        'uses' => $controller.'GruposAcademicosController@cambiar_grupo'
    ]);

}); 