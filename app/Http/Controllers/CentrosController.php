<?php

namespace App\Http\Controllers;

use App\Models\centros;
use Illuminate\Http\Request;

class CentrosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $centros = Centros::all();

       // dd($personas);
        return view('centros.index', compact('centros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("centros.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // 1. Validar los datos que vienen del formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'costo'  => 'required|numeric|min:0',
        ], [
            // Mensajes personalizados (opcional para mantener el tono amigable)
            'nombre.required' => '¡Uy! Olvidaste ponerle un nombre al centro.',
            'costo.required'  => 'Es necesario asignar un costo mensual.',
            'costo.numeric'   => 'El costo debe ser un número válido.',
        ]);

        // 2. Crear el registro utilizando el modelo
        Centros::create([
            'nom' => $request->nombre,
            'costo'  => $request->costo,
        ]);

        // 3. Redirigir al listado con un mensaje de éxito
        return redirect()->route('centros.index')
            ->with('success', '¡Genial! El centro "' . $request->nombre . '" se ha creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_centro)
    {
        $centro = Centros::findOrFail($id_centro);
    
        return view('centros.show', compact('centro'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Centros $centro)
    {
        //
        return view('centros.edit', compact('centro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, centros $centro)
    {
        //
        $centro->update($request->all());

       return redirect()->route('centros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(centros $centro)
    {
        //
        $centro->delete();
        return redirect()->route('centros.index');
    }
}
