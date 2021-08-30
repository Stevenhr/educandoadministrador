<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matricula extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_entrevistas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'd_fecha_entrevista',
        'd_hora_entrevista',
        'vc_form_documento_entrevista',
        'tx_observacion',
        'i_estado'
    ];
    public $timestamps = true;

}