<?php
    	

    Route::group(['middleware' => 'auth'], function(){
        $controller = "\\App\\Modulos\\Usuario\\Controllers\\";
        //$controller = "\\educando\\usuario\\Controllers\\";
        

        Route::resource('usuarios', $controller .'UsuarioController'); 

        Route::post('/consultar-usuarios-area', [  
            'uses' => $controller .'UsuarioController@consultarUsuariosArea' ,
            'as' => 'consultar-usuarios-area' 
        ]);	    

        Route::post('/reset-password', [  
            'uses' => $controller .'UsuarioController@resetPassword' ,
            'as' => 'reset-password' 
        ]);    
            
        Route::get('/gestionar-usuarios',[
        	'uses' => $controller .'UsuarioController@inicio',
        	 'as' =>  'gestionar-usuarios',
        ]);

        Route::get('/usuarios-gestion', [
            'uses' => $controller.'UsuarioController@index_gestion',
            'as' => 'usuarios-gestion'
        ]);

        Route::post('/obtener_tabla_usuarios_gestion', [
            'uses' => $controller.'UsuarioController@obtener_tabla_usuarios_gestion',
            'as' => 'obtener_tabla_usuarios_gestion'
        ]);

    });  