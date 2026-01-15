<?php

namespace App\Modulos\Concepto;

use Illuminate\Database\Eloquent\Model;

class ConceptoItem extends Model
{
    protected $table = 'concepto_items';

    protected $fillable = [
        'concepto_id',
        'codigo',
        'nombre',
        'orden',
        'activo'
    ];

    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }

    public function valores()
    {
        return $this->hasMany(ConceptoValor::class);
    }
}
