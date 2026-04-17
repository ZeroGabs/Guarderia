<?php

namespace App\Http\Controllers;

use App\Models\Abono;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
       $abonos=Abono::join('registro_cuentas', 'abonos.id_regcuenta', 'registro_cuentas.id_regcuenta')
        ->join('familiares','registro_cuentas.id_fam','familiares.id_fam')
        ->join('ninios','familiares.id_ninio','ninios.id_ninio')
        ->join('personas','ninios.id_persona','personas.id_persona')
        ->join('personas as personas_tutor','familiares.id_persona','personas_tutor.id_persona')
        ->select('abonos.id_abono','abonos.cantidad', 'abonos.fecha', 'personas.nom AS nombre_ninio', 'personas_tutor.nom AS nombre_tutor', 'registro_cuentas.cuenta')
        ->get();

       // dd($personas);
        return view('abonos.index', compact('abonos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("abonos.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Abono::create($request->all());
        return redirect()->route('abonos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Abono $abono)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Abono $abono)
    {
         return view('abonos.edit', compact('abono'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Abono $abono)
    {
        $abono->update($request->all());

       return redirect()->route('abonos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Abono $abono)
    {
        $abono->delete();
        return redirect()->route('abonos.index');
    }
}
