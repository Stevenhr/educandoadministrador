<?php

namespace App\Modulos\Docente;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Desarrollo extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_desarrollo_actividades';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'dt_fecha',
        'i_fk_id_grupo',
        'vc_descripcion',
        'vc_evidencia',
        'i_fk_id_docente',
    ];
    public $timestamps = true;
    
}
