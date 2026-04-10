<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class baja_ninios extends Model
{
    //
    protected $table="baja_ninios";
    //protected $primary_key="id_abono";
    public $timestamps = false;

    protected $fillable=[
        "id_baja",
        "id_ninio",
        "motivo",
        "fecha"	
    ];
}
