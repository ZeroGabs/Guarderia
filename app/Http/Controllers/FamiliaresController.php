<?php

namespace App\Http\Controllers;

use App\Models\familiares;
use Illuminate\Http\Request;

class FamiliaresController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $familiares = Familiares::all();
        return view('familiares.index', compact('familiares'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
         return view("familiares.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Familiares::create($request->all());
        return redirect()->route('familiares.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(familiares $familiar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(familiares $familiar)
    {
        return view('familiares.edit', compact('familiar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, familiares $familiar)
    {
        $familiar->update($request->all());

       return redirect()->route('familiares.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(familiares $familiar)
    {
        $familiar->delete();
        return redirect()->route('familiares.index');
    }
}
