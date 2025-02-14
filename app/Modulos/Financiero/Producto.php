<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Producto extends Model
{
    use SoftDeletes;

    protected $table = 'tbl_finan_productos';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'vc_concepto',
        'i_fk_id_tipo',
        'i_estado'
    ];
    public $timestamps = true;

    public function tipo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }

    /**
     * Scope para filtrar productos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('i_estado', 1);
    }

    /**
     * Accesor para obtener el estado en texto
     */
    public function getEstadoTextoAttribute()
    {
        return $this->i_estado ? 'Activo' : 'Inactivo';
    }
    
}
