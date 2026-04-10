<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ninios extends Model
{
    //
     protected $table="ninios";
    public $timestamps = false;

    protected $fillable=[
        "id_ninio",
        "matricula",
        "fecha",
        "id_persona",
        "id_centro" 	
    ];
}
