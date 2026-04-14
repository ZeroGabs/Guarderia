<?php

namespace App\Http\Controllers;

use App\Models\registro_cuentas;
use Illuminate\Http\Request;

class RegistroCuentasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registro_cuentas = registro_cuentas::all();
        return view('registro_cuentas.index', compact('registro_cuentas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('registro_cuentas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        registro_cuentas::create($request->all());
        return redirect()->route('registro_cuentas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(registro_cuentas $registro_cuenta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(registro_cuentas $registro_cuenta)
    {
        return view('registro_cuentas.edit', compact('registro_cuenta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, registro_cuentas $registro_cuenta)
    {
        $registro_cuenta->update($request->all());

       return redirect()->route('registro_cuentas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(registro_cuentas $registro_cuenta)
    {
        $registro_cuenta->delete();
        return redirect()->route('registro_cuentas.index');
    }
}
