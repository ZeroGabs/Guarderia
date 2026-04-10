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
        //
        return view("familiares.index");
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
        //
        Familiares::create($request->all());

        return("ok");
    }

    /**
     * Display the specified resource.
     */
    public function show(familiares $familiares)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(familiares $familiares)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, familiares $familiares)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(familiares $familiares)
    {
        //
    }
}
