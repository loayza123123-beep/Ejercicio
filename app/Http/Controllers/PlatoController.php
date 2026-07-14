<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;

class PlatoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('platos.index', compact('platos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('platos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'precio' => 'required|numeric|min:0',
            'categoria' => 'required|string',
            'estado' => 'required|boolean'
        ]);

        Plato::create($request->all());
        return redirect()->route('platos.index')->with('success', 'Plato Creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Plato $plato)
    {
        return view('platos.show', compact('plato'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Plato $plato)
    {
        return view('platos.edit', compact('plato'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Plato $plato)
    {
        $request->validate([
            'nombre' => 'required|string',
            'precio' => 'required|decimal',
            'categoria' => 'required|string',
            'estado' => 'required|boolean'
        ]);

        $plato->update($request->all());
        return redirect()->route('platos.index')->with('success', 'Plato actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Plato $plato)
    {
        //
    }
}
