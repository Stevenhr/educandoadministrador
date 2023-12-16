<?php

namespace App\Modulos\Area;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Area extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_areas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'vc_nombre', 
        'vc_descripcion',
        'i_vigencia', 
        'i_estado',
        'vc_color'
    ];
    public $timestamps = true;


}