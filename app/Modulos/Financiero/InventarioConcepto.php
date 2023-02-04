<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modulos\Financiero\ConceptosGasto;

class InventarioConcepto extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_finan_inventario';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_concepto', 
        'i_cantidad',
        'i_cantidad_vendido',
        'i_cantidad_saldo'
    ];
    public $timestamps = true;


    public function conceptoGasto()
    {
        return $this->belongsTo(ConceptosGasto::class, 'i_fk_id_concepto', 'i_pk_id');
    }

}
