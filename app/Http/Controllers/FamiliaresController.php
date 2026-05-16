<?php

namespace App\Http\Controllers;

use App\Models\familiares;
use Illuminate\Http\Request;

class FamiliaresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $familiares = familiares::join('personas as p_familiar', 'familiares.id_persona', '=', 'p_familiar.id_persona')
        ->join('parentezcos', 'familiares.id_parentezco', '=', 'parentezcos.id_parentezco')
        ->join('ninios', 'familiares.id_ninio', '=', 'ninios.id_ninio')
        ->join('personas as p_ninio', 'ninios.id_persona', '=', 'p_ninio.id_persona')
        ->select(
            'familiares.id_fam',
            'familiares.DNI',
            'familiares.dir',
            'p_familiar.nom AS nombre_familiar', // Nombre del adulto
            'p_familiar.ap AS apellido_familiar',
            'parentezcos.nombre AS parentesco',    // Ejemplo: Madre, Padre
            'p_ninio.nom AS nombre_ninio'         // Nombre del menor asignado
        )
        ->whereNull('familiares.deleted_at')
        ->get();
        return view('familiares.index', compact('familiares'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view("familiares.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Familiares::create($request->all());
        return redirect()->route('familiares.index');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(familiares $familiar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(familiares $familiar)
    {
        return view('familiares.edit', compact('familiar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, familiares $familiar)
    {
        $familiar->update($request->all());

       return redirect()->route('familiares.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(familiares $familiar)
    {
        $familiar->delete();
        return redirect()->route('familiares.index');
    }
}
