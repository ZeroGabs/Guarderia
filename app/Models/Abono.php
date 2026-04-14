<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Abono extends Model
{
    use softDeletes;
    protected $table="abonos";
    protected $primaryKey="id_abono";
    public $timestamps = false;

    protected $fillable=[
        "id_abono",
        "cantidad",
        "fecha",
        "id_regcuenta" 	
    ];

}
