<?php

namespace App\Http\Controllers;

use App\Models\baja_ninios;
use Illuminate\Http\Request;

class BajaNiniosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $baja_ninios = Baja_Ninios::all();
        return view('baja_ninios.index', compact('baja_ninios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view("baja_ninios.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       Baja_Ninios::create($request->all());
        return redirect()->route('baja_ninios.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Baja_Ninios $baja_ninio)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Baja_Ninios $baja_ninio)
    {
        return view('baja_ninios.edit', compact('baja_ninio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Baja_Ninios $baja_ninio)
    {
        $baja_ninio->update($request->all());

       return redirect()->route('baja_ninios.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Baja_Ninios $baja_ninio)
    {
        $baja_ninio->delete();
        return redirect()->route('baja_ninios.index');

    }
}
