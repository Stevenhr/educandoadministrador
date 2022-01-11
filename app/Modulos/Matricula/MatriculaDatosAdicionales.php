<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class MatriculaDatosAdicionales extends Model
{
    protected $table = 'tbl_matricula_datos_adicionales';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_matricula',
        'i_fk_id_user',
        'i_limitaciones',
        'i_capacidades',
        'tx_problematicas',
        'vc_sector_privado',
        'vc_sector_privado_cual',
        'vc_otro_municipio',
        'vc_otro_municipio_cual',
        'vc_institu_bienestar',
        'vc_institu_bienestar_cual',
        'vc_situa_anterior',
        'i_fk_tipo_documento_f2',
        'vc_num_documento_f2',
        'i_fk_departamento_f2',
        'i_fk_municipio_f2',
        'name_f2',
        'vc_segundo_nombre_f2',
        'vc_primer_apellido_f2',
        'vc_segundo_apellido_f2',
        'vc_direccion_f2',
        'vc_telefono_f2',
        'vc_celular_f2',
        'vc_parentesco_f2',
        'vc_pais_f2',
        'd_fecha_vencimiento_f2',
        'vc_acudiente_f2',
        'i_fk_tipo_documento_f1',
        'vc_num_documento_f1',
        'i_fk_departamento_f1',
        'i_fk_municipio_f1',
        'name_f1',
        'vc_segundo_nombre_f1',
        'vc_primer_apellido_f1',
        'vc_segundo_apellido_f1',
        'vc_direccion_f1',
        'vc_telefono_f1',
        'vc_celular_f1',
        'vc_parentesco_f1',
        'vc_pais_f1',
        'd_fecha_vencimiento_f1',
        'vc_acudiente_f1',
    ];
    public $timestamps = true;

    protected $appends = ['Full_Name_Acudiente_Uno'];

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

    public function tipo_institucion()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_tipo_institucion', 'i_pk_id');
    }

    public function tipo_documento1()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_tipo_documento_f1', 'i_pk_id');
    }
    public function tipo_documento2()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_tipo_documento_f2', 'i_pk_id');
    }

    public function departamento1()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_departamento_f1', 'i_pk_id');
    }
    public function departamento2()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_departamento_f2', 'i_pk_id');
    }

    public function municipio1()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_municipio_f1', 'i_pk_id');
    }
    public function municipio2()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_municipio_f2', 'i_pk_id');
    }

    public function getFullNameAcudienteUnoAttribute()
    {
        return trim($this->vc_primer_apellido_f1). ' ' . trim($this->vc_segundo_apellido_f1). ' ' . trim($this->name_f1) . ' ' . trim($this->vc_segundo_nombre_f1);
    }
    public function usuariof2()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'vc_num_documento_f2', 'i_cedula');
    }

}