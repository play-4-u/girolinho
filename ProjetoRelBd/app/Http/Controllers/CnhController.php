<?php

namespace App\Http\Controllers;

use App\Models\cnh;
use App\Models\funcionario;
use Illuminate\Http\Request;

class CnhController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cnhs = cnh::with('funcionario')->get();
        return view('cnhs.index', compact('cnhs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $funcionarios = funcionario::all();
        return view('cnhs.create', compact('funcionarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|unique:cnhs,numero',
            'categoria' => 'required',
            'validade' => 'required|date',
            'funcionario_id' => 'required|exists:funcionarios,id',
        ]);

        cnh::create($request->all());

        return redirect()->route('cnhs.index')->with('success', 'CNH criada com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(cnh $cnh)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(cnh $cnh)
    {
        $funcionarios = funcionario::all();
        return view('cnhs.edit', compact('cnh', 'funcionarios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, cnh $cnh)
    {
        $request->validate([
            'numero' => 'required|unique:cnhs,numero,' . $cnh->id,
            'categoria' => 'required',
            'validade' => 'required|date',
            'funcionario_id' => 'required|exists:funcionarios,id',
        ]);

        $cnh->update($request->all());

        return redirect()->route('cnhs.index')->with('success', 'CNH atualizada com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(cnh $cnh)
    {
        $cnh->delete();
        return redirect()->route('cnhs.index')
        ->with('success', 'CNH excluída com sucesso.');
    }
}
