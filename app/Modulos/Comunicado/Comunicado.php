<?php

namespace App\Modulos\Comunicado;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comunicado extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_comunicados';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_docente', //Emisor del mensaje 
        'i_fk_id_estudiante', //Remisor del mensaje 
        'i_fk_id_acudiente',
        'i_fk_id_grupo',
        'vc_comunicado',
        'i_vigencia',
        'i_remitente',
        'vc_tipo',
        'vc_titulo',
        'vc_adjunto',
    ];
    public $timestamps = true;
    
    public function docente()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_docente', 'id');
    }

    public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }

    public function acudiente()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_acudiente', 'id');
    }

    public function grupo()
    {
         return $this->belongsTo(config('modelos.gruposAcademicos'), 'i_fk_id_grupo', 'i_pk_id');
    }
    
}
