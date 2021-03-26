<?php

namespace App\Modulos\Boletin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Boletin extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_boletines';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
       
    ];
    public $timestamps = true;
    
}