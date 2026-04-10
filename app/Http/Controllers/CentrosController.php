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
       Centros::create($request->all());
       return redirect()->route('centros.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Centros $centro)
    {
        //
        return "hola desde show";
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
