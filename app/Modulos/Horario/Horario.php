<?php

namespace App\Modulos\Horario;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Horario extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_horarios';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_grupo', 'i_fk_id_asignatura_lun', 'i_fk_id_asignatura_mar','i_fk_id_asignatura_mier','i_fk_id_asignatura_jue','i_fk_id_asignatura_vie', 'i_fk_id_hora_ini',
        'i_fk_id_hora_fin','i_vigencia','i_estado'
    ];
    public $timestamps = true;
    
    public function grupo()
    {
        return $this->hasMany(config('modelos.gruposAcademicos'), 'i_pk_id', 'i_fk_id_grupo');   
    }
    public function asiglunes()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_lun', 'i_pk_id');
    }

    public function asigmart()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_mar', 'i_pk_id');
    }

    public function asigmier()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_mier', 'i_pk_id');
    }

    public function asigjuev()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_jue', 'i_pk_id');
    }

    public function asigvier()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_vie', 'i_pk_id');
    }

    public function asigday6()
    {
         return $this->belongsTo(config('modelos.asignatura'),'i_fk_id_asignatura_day6', 'i_pk_id');
    }

    public function horaIni()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_hora_ini', 'i_pk_id');
    }

    public function horaFin()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_hora_fin', 'i_pk_id');
    }
}
