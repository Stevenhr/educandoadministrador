<?php

return array( 
 
  'conexion' => 'db_principal', 
  'conexionadm' => 'mysql', 
  'modulo' => '1', 
  'seccion' => 'Personas', 
  'prefijo_ruta' => 'personas', 
  'prefijo_ruta_modulo' => 'actividad', 
 
  'modelo_user' => 'educando\usuario\User',
  'modelo_user_local' => 'App\Modulos\Usuario\User',
  'modelo_tipo' => 'educando\usuario\Tipo', 
  'modelo_darametrodetalles' => 'educando\usuario\ParametroDetalles', 
  'modelo_actividad' => 'educando\usuario\Actividad',  
  'modelo_modulo' => 'educando\usuario\Modulo', 
  
   
  //vistas que carga las vistas 
  'vista_lista' => 'list', 
 

 
 
);