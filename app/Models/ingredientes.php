<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ingredientes extends Model
{
    use softDeletes;

    protected $table="ingredientes";
    protected $primaryKey="id_ingrediente";
    public $timestamps = false;

    protected $fillable=[

        "id_ingrediente",
        "nombre",
    ];
}
