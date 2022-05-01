<?php

namespace App\Modulos\Contenido;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contenido extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_contenidos';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_grupo', 'i_fk_id_user', 'dt_contenido','tx_descripcion_contenido','vc_contenido'
    ];
    public $timestamps = true;
    
    public function grupo()
    {
        return $this->hasMany(config('modelos.gruposAcademicos'), 'i_pk_id', 'i_fk_id_grupo');   
    }

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }
  
}
