<?php

namespace App\Http\Controllers;

use App\Models\funcionario;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $funcionarios = funcionario::all();
        return view('funcionarios.index', compact('funcionarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('funcionarios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required',
            'email' => 'required|email',
        ]);

        funcionario::create($request->all());

        return redirect()->route('funcionarios.index')
                         ->with('success', 'Funcionário criado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(funcionario $funcionario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(funcionario $funcionario)
    {
        return view('funcionarios.edit', compact('funcionario'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, funcionario $funcionario)
    {
        $request->validate([
            'nome' => 'required',
            'email' => 'required|email|unique:funcionarios,email,' . $funcionario->id,
        ]);

        $funcionario->update($request->all());

        return redirect()->route('funcionarios.index')
                         ->with('success', 'Funcionário atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(funcionario $funcionario)
    {
        $funcionario->delete();
        return redirect()->route('funcionarios.index')
                         ->with('success', 'Funcionário excluído com sucesso.');
    }
}
