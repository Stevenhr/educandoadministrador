<?php

namespace App\Modulos\Usuario;

use App\Modulos\Radicacion\Documentacion\Documentacion;
use Illuminate\Notifications\Notifiable;

use educando\usuario\User as UserM;
class User extends UserM
{
    public function __construct()
    {
    	
    }    

    public function matriculas()
    {
        return $this->hasMany('App\Modulos\Matricula\Matricula', 'i_fk_id_user', 'id');
    }   

}