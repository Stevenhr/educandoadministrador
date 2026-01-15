<?php

namespace App\Modulos\Concepto;

use Illuminate\Database\Eloquent\Model;

class ConceptoValor extends Model
{
    protected $table = 'concepto_valores';

    protected $fillable = [
        'concepto_id',
        'concepto_item_id',
        'anio',
        'grado_id',
        'valor'
    ];

    public function concepto()
    {
        return $this->belongsTo(Concepto::class);
    }

    public function item()
    {
        return $this->belongsTo(ConceptoItem::class, 'concepto_item_id');
    }
}
