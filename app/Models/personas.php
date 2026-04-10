<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class personas extends Model
{
    use softDeletes;
    protected $table="personas";
    protected $primaryKey="id_persona";
    public $timestamps = false;

    protected $fillable=[
        "id_persona",
        "nom",
        "ap",
        "am",
        "fecha_nac" 	
    ];
}
