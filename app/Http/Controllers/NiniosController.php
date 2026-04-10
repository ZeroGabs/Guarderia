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
        //
        return view("ninios.index");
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
        //
        Ninios::create($request->all());

        return("ok");
    }

    /**
     * Display the specified resource.
     */
    public function show(ninios $ninios)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ninios $ninios)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ninios $ninios)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ninios $ninios)
    {
        //
    }
}
