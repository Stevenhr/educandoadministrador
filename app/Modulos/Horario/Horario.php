<?php

namespace App\Modulos\Horario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Horario extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_horarios';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_grupo', 'i_fk_id_asignatura_lun', 'i_fk_id_asignatura_mar','i_fk_id_asignatura_mier','i_fk_id_asignatura_jue','i_fk_id_asignatura_vie', 'i_fk_id_hora_ini',
        'i_fk_id_hora_fin','i_vigencia','i_estado'
    ];
    public $timestamps = true;
    
   

}
