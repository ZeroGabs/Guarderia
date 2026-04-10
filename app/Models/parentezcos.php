<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class parentezcos extends Model
{
    use softDeletes;
    //
    protected $table="parentezcos";
    protected $primaryKey="id_parentezco";
    public $timestamps = false;

    protected $fillable=[
        "id_parentezco",
        "nombre"	
    ];
}
