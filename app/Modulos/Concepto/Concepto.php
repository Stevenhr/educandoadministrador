<?php

namespace App\Modulos\Concepto;

use Illuminate\Database\Eloquent\Model;

class Concepto extends Model
{
    protected $table = 'conceptos';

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
        return $this->hasMany(ConceptoItem::class);
    }

    public function valores()
    {
        return $this->hasMany(ConceptoValor::class);
    }
}
