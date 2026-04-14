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
        $ninios = Ninios::all();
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
