<?php

namespace App\Http\Controllers;

use App\Models\ingredientes;
use Illuminate\Http\Request;

class IngredientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $ingredientes = Ingredientes::all();
        return view('ingredientes.index', compact('ingredientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('ingredientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Ingredientes::create($request->all());
        return redirect()->route('ingredientes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ingredientes $ingrediente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ingredientes $ingrediente)
    {
        //
        return view('ingredientes.edit', compact('ingrediente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ingredientes $ingrediente)
    {
        //
        $ingrediente->update($request->all());

       return redirect()->route('ingredientes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ingredientes $ingrediente)
    {
        //
        $ingrediente->delete();
        return redirect()->route('ingredientes.index');
    }
}
