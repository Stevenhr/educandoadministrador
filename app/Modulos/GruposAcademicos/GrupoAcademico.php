<?php

namespace App\Modulos\GruposAcademicos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrupoAcademico extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_grupos';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'vc_grupo', 
        'vc_descripcion',
        'i_fk_grado',
        'vc_year', 
        'i_estado',
        'i_fk_id_user'
    ];
    public $timestamps = true;

}