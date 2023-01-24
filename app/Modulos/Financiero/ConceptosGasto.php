<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modulos\Financiero\ConceptosFacturas;
class ConceptosGasto extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_finan_conceptos_gasto';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'vc_concepto', 
        'i_grado', 
        'i_fk_id_tipo',
        'i_valor',
        'i_descuento',
        'i_valor_descuento', 
        'i_dias_descuento',
        'i_vigencia',
        'i_fk_id_user',
        'i_estado',
        'd_fecha_cobro',
        'i_reporte',
        'i_uniforme'
    ];
    public $timestamps = true;
     public function tipo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }
     public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }
    public function vigencia()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_vigencia', 'i_pk_id');
    }

    public function grado()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_grado', 'i_pk_id');
    }

    public function conceptofactura()
    {
        return $this->hasMany(ConceptosFacturas::class, 'i_fk_id_concepto', 'i_pk_id');
    }
}
