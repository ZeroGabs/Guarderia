<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class baja_ninios extends Model
{
    
    use softDeletes;
    protected $table="baja_ninios";
    protected $primaryKey="id_baja";
    public $timestamps = false;

    protected $fillable=[
        "id_baja",
        "id_ninio",
        "motivo",
        "fecha"	
    ];
}
