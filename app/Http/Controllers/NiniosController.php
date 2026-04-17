<?php

namespace App\Http\Controllers;

use App\Models\ninios;
use Illuminate\Http\Request;

class NiniosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ninios = ninios::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
        ->join('centros', 'ninios.id_centro', '=', 'centros.id_centro')
        ->select(
            'ninios.id_ninio',
            'ninios.matricula',
            'ninios.fecha',
            'personas.nom AS nombre_ninio', // Alias para la vista
            'personas.ap AS apellido_paterno',
            'centros.nom AS nombre_centro'   // Alias para el centro
        )
        ->whereNull('ninios.deleted_at') // Filtro para Soft Deletes
        ->get();
        return view('ninios.index', compact('ninios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("ninios.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Ninios::create($request->all());
        return redirect()->route('ninios.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(ninios $ninio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ninios $ninio)
    {
        return view('ninios.edit', compact('ninio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ninios $ninio)
    {
        $ninio->update($request->all());

       return redirect()->route('ninios.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ninios $ninio)
    {
        $ninio->delete();
        return redirect()->route('ninios.index');
    }
}
