<?php

namespace App\Modulos\Circular;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Circular extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_circulares';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'vc_form_circular', 
        'vc_descripcion', 
        'i_fk_id_user_action',
        'i_vista',
        'vc_titulo'
    ];
    public $timestamps = true;
    
}
