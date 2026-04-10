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
        //
         return view("baja_ninios.index");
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
        //
         BajaNinios::create($request->all());

        return("ok");

    }

    /**
     * Display the specified resource.
     */
    public function show(baja_ninios $baja_ninios)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(baja_ninios $baja_ninios)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, baja_ninios $baja_ninios)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(baja_ninios $baja_ninios)
    {
        //
    }
}
