<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class familiares extends Model
{
    //
    protected $table="familiares";
    public $timestamps = false;

    protected $fillable=[
        "id_fam",
        "id_persona",
        "DNI",
        "dir",
        "id_parentezco",
        "id_ninio" 	
    ];
}
