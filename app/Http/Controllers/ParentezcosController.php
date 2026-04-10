<?php

namespace App\Http\Controllers;

use App\Models\parentezcos;
use Illuminate\Http\Request;

class ParentezcosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Hace lo que hayas escrito en el index de la carpeta correspondiente y toma todos los registros hechos en la bd
        $parentezcos = Parentezcos::all();
        return view('parentezcos.index', compact('parentezcos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view("parentezcos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Parentezcos::create($request->all());
        return redirect()->route('parentezcos.index');
        //pide todo lo que se registre en create y lo returna a el index, mostrando asi todo lo que agreguemos.
    }

    /**
     * Display the specified resource.
     */
    public function show(Parentezcos $parentezco)
    {
        //
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(parentezcos $parentezco)
    {
        //Muestra la vista de la carpeta edit correspondiente.
        return view('parentezcos.edit', compact('parentezco'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, parentezcos $parentezco)
    {
        ////Toma los datos del foreach para actualizarlos y returna la carpeta index que tiene los datos registrados y el aumento.
        $parentezco->update($request->all());

       return redirect()->route('parentezcos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(parentezcos $parentezco)
    {
        //Lo mismo pero ahora los elimina, para esto es necesario un atributo "deleted at" en la tabla correspondiente; para que guarde el dia en el que
        //se elimino el registro.
        $parentezco->delete();
        return redirect()->route('parentezcos.index');

    }
}
