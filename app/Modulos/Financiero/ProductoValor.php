<?php

namespace App\Modulos\Financiero;

use Illuminate\Database\Eloquent\Model;

class ProductoValor extends Model
{

    protected $table = 'tbl_finan_productos_valor';
    protected $primaryKey = 'i_pk_id';
    protected $fillable = [
        'i_fk_producto', 
        'i_fk_vigencia', 
        'i_fk_grado', 
        'i_fk_talla', 
        'i_valor', 
        'i_valor_full'
    ];

    /**
     * Relación con el producto
     */
    public function producto()
    {
        return $this->belongsTo(config('modelos.producto'), 'i_fk_producto', 'i_pk_id');
    }

    /**
     * Relación con la vigencia (Año)
     */
    public function vigencia()
    {
        return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_vigencia', 'i_pk_id');
    }

    /**
     * Relación con el grado
     */
    public function grado()
    {
        return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_grado', 'i_pk_id');
    }

    /**
     * Relación con la talla
     */
    public function talla()
    {
        return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_talla', 'i_pk_id');
    }

    /**
     * Scope para filtrar valores por vigencia (año)
     */
    public function scopePorVigencia($query, $vigenciaId)
    {
        return $query->where('i_fk_vigencia', $vigenciaId);
    }

    /**
     * Scope para filtrar por grado
     */
    public function scopePorGrado($query, $gradoId)
    {
        return $query->where('i_fk_grado', $gradoId);
    }

    /**
     * Scope para filtrar por talla
     */
    public function scopePorTalla($query, $tallaId)
    {
        return $query->where('i_fk_talla', $tallaId);
    }

    /**
     * Accesor para obtener el valor con formato de moneda
     */
    public function getValorFormateadoAttribute()
    {
        return number_format($this->i_valor, 2, ',', '.');
    }

    /**
     * Accesor para obtener el valor full con formato de moneda
     */
    public function getValorFullFormateadoAttribute()
    {
        return number_format($this->i_valor_full, 2, ',', '.');
    }
}
