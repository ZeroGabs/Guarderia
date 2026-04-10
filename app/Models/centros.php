<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class centros extends Model
{
    use softDeletes;
    //
    protected $table="centros";
    protected $primaryKey="id_centro";
    public $timestamps = false;

    protected $fillable=[
        "id_centro",
        "nom",
        "costo"	
    ];
}
