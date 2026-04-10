<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class platos extends Model
{
    use softDeletes;
    //
    protected $table="platos";
    protected $primaryKey="id_plato";
    public $timestamps = false;

    protected $fillable=[
        "id_plato",
        "nombre",
        "precio",	
    ];
}
