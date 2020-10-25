<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'tbl_matriculas';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_user', 'vc_grado','dt_year','i_id_user_action',
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }


}