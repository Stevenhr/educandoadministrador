<?php

namespace App\Modulos\Logro;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Logro extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_logros';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        
        'i_fk_id_grado',
        'i_fk_id_asignatura',
        'i_fk_id_modulo',
        'i_fk_id_vigencia',
        'i_fk_id_user_accion',
        'tx_logro',
        'i_tipo'

    ];
    public $timestamps = true;

    public function grado()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_grado', 'i_pk_id');
    }
    public function asignatura()
    {
         return $this->belongsTo(config('modelos.asignatura'), 'i_fk_id_asignatura', 'i_pk_id');
    }

    public function modulo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_modulo', 'i_pk_id');
    }

    public function vigencia()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_vigencia', 'i_pk_id');
    }

    public function user_accion()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user_accion', 'id');
    }


}
