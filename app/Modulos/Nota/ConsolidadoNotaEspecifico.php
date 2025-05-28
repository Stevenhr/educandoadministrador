<?php

namespace App\Modulos\Nota;


use Illuminate\Database\Eloquent\Model;

class ConsolidadoNotaEspecifico extends Model
{
    protected $table = 'tbl_consolidado_nota_especifico';
    protected $primaryKey = 'i_pk_id';  // ← clave primaria personalizada
    public $incrementing = true;        // ← es autoincremental
    public $timestamps = true;

    protected $fillable = [
        'i_fk_id_estudiante',
        'i_fk_id_grupo',
        'i_fk_id_periodo',
        'vc_year',
        'i_fk_id_asignatura',
        'i_fk_id_modulo',
        'vc_modulo',
        'd_promedio_total',
        'd_ser',
        'd_saber',
        'd_saberh',
    ];

    public function estudiante()
    {
        return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }

    public function asignatura()
    {
         return $this->belongsTo(config('modelos.asignatura'), 'i_fk_id_asignatura', 'i_pk_id');
    }

    public function periodo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_periodo', 'i_pk_id');
    }
}
