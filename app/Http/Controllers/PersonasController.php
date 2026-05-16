<?php

//ALTER TABLE `nombre_tabla` MODIFY COLUMN `id` INT NOT NULL AUTO_INCREMENT;
//Para añadir un incremento a una tabla ya creada.
//php artisan make:model personas -cr (Para crear un modelo y su controlador, debera tener exactamente eel mismo nombre que en la base de datos)

namespace App\Http\Controllers;

use App\Models\Personas;
use Illuminate\Http\Request;

class PersonasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Hace lo que hayas escrito en el index de la carpeta correspondiente y toma todos los registros hechos en la bd
        $personas = Personas::all();
        return view('personas.index', compact('personas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('personas.create');
        //Muestra la vista del codigo de la carpeta create.blade
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        Personas::create($request->all());
        return redirect()->route('personas.index');
        //pide todo lo que se registre en create y lo returna a el index, mostrando asi todo lo que agreguemos.
    }

    /**
     * Display the specified resource.
     */
    public function show(Personas $persona)
    {
        $personas = Personas::findOrFail($id);
        return view('personas.show', compact('personas'));

        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Personas $persona)
    {
        //dd($persona);
        return view('personas.edit', compact('persona'));
        ////Muestra la vista de la carpeta edit correspondiente.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Personas $persona)
    {
       $persona->update($request->all());

       return redirect()->route('personas.index');
        //Toma los datos del foreach para actualizarlos y returna la carpeta index que tiene los datos registrados y el aumento.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Personas $persona)
    {
        //dd($persona);
        $persona->delete();
        return redirect()->route('personas.index');

        // //Lo mismo pero ahora los elimina, para esto es necesario un atributo "deleted at" en la tabla correspondiente; para que guarde el dia en el que
        //se elimino el registro.
    }
}