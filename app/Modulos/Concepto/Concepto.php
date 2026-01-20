<?php

namespace App\Modulos\Concepto;

use Illuminate\Database\Eloquent\Model;

class Concepto extends Model
{
    protected $table = 'conceptos';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'tipo',
        'requiere_matricula',
        'activo'
    ];

    public function items()
    {
        return $this->belongsToMany(
            config('modelos.parametroDetalles'),
            'concepto_parametros',
            'concepto_id',
            'parametro_detalle_id',
            'id',
            'i_pk_id'
        )->whereNull('concepto_parametros.deleted_at');
    }

    public function valores()
    {
        return $this->hasMany(ConceptoValor::class);
    }
}
