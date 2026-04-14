<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class registro_cuentas extends Model
{
    use softDeletes;
    protected $table="registro_cuentas";
    protected $primaryKey="id_regcuenta";
    public $timestamps = false;

    protected $fillable=[
        "id_regcuenta",
        "id_fam",
        "cuenta",
    ];
}
