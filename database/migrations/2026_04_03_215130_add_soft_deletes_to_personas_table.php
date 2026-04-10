<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
//Para hacer esta migracion necesitamos ejecutar el comando de abajo, obvio cambiando sus valores a la tabla correspondiente y añadiendo lo que se ve.
//php artisan make:migration add_soft_deletes_to_centros_table --table=centros
//Sera necesario ejecutar la migracion con el siguiente comando
//php artisan migrate
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('personas', function (Blueprint $table) 
        {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) 
        {
            $table->dropSoftDeletes();
        });

    }
};
