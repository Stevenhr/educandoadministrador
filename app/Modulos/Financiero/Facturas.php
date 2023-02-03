<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modulos\Matricula\Matricula;
use App\Modulos\Financiero\ConceptosFacturas;
use App\Modulos\Financiero\ConceptosGasto;
class Facturas extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_finan_facturas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_matricula', 
        'tt_fecha',
        'tt_fecha_registro',
        'i_valor',
        'i_usuario', 
        'i_fk_id_tipo', 
        'i_estado', 
        'tx_observacion', 
        'tx_referencia', 
        'i_fk_id_modo', 
        'i_vigencia'
    ];
    public $timestamps = true;


    public function matricula()
    {
      return $this->belongsTo(Matricula::class, 'i_fk_id_matricula' ,'i_pk_id')->withTrashed();
    }
    public function tipo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }
    
    public function conceptofactura()
    {
        return $this->hasMany(ConceptosFacturas::class, 'i_fk_id_factura', 'i_pk_id');
    }

    public function conceptofacturaPivot()
    {
        return $this->belongsToMany(ConceptosGasto::class, 'tbl_finan_conceptos_facturas', 'i_fk_id_factura', 'i_fk_id_concepto')->withPivot(["i_valor_aplicado"])->orderBy('tbl_finan_conceptos_gasto.vc_concepto', 'desc');;
    }

    public function usuarioAccion()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_usuario', 'id');
    }

    public function modo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_modo', 'i_pk_id');
    }

}
