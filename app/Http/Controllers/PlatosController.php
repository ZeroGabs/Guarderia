<?php

namespace App\Http\Controllers;

use App\Models\platos;
use Illuminate\Http\Request;

class PlatosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $platos = Platos::all();
        return view('platos.index', compact('platos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('platos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        Platos::create($request->all());
        return redirect()->route('platos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(platos $plato)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(platos $plato)
    {
        //
        return view('platos.edit', compact('plato'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Platos $plato)
    {
        //
        $plato->update($request->all());

       return redirect()->route('platos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platos $plato)
    {
        //
        $plato->delete();
        return redirect()->route('platos.index');

    }
}
