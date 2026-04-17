<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbonoController;
use App\Http\Controllers\PersonasController;
use App\Http\Controllers\NiniosController;
use App\Http\Controllers\FamiliaresController;
use App\Http\Controllers\ParentezcosController;
use App\Http\Controllers\BajaNiniosController;
use App\Http\Controllers\CentrosController;
use App\Http\Controllers\PlatosController;
use App\Http\Controllers\IngredientesController;
use App\Http\Controllers\RegistroCuentasController;
use App\Http\Controllers\MenusController;
Route::get('/', function () {
    return view('home');
});

Route::resource("abonos",AbonoController::class);
Route::resource("personas",PersonasController::class);
Route::resource("ninios",NiniosController::class);
Route::resource("familiares",FamiliaresController::class);
Route::resource("parentezcos",ParentezcosController::class);
Route::resource("baja_ninios",BajaNiniosController::class);
Route::resource("centros",CentrosController::class);
Route::resource("platos",PlatosController::class);
Route::resource("ingredientes",IngredientesController::class);
Route::resource("registro_cuentas",RegistroCuentasController::class);
Route::resource("menus",MenusController::class);
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
