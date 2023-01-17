<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;
use App\Modulos\Financiero\Facturas;
use App\Modulos\Financiero\ConceptosGasto;

class ConceptosFacturas extends Model
{
    protected $table = 'tbl_finan_conceptos_facturas';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_factura', 'i_fk_id_concepto', 'i_valor_aplicado'
    ];
    public $timestamps = true;

     public function factura()
    {
      return $this->belongsTo(Facturas::class, 'i_fk_id_factura', 'i_pk_id');
    }
     public function conceptoGasto()
    {
         return $this->belongsTo(ConceptosGasto::class, 'i_fk_id_concepto', 'i_pk_id');
    }
    public function conceptoGastoFis()
    {
         return $this->belongsTo(ConceptosGasto::class, 'i_fk_id_concepto', 'i_pk_id')->where('i_reporte',1);
    }
}
