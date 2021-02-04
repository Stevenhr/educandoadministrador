<?php

namespace App\Modulos\Observador;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Observador extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_observaciones';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        
    ];
    public $timestamps = true;

}