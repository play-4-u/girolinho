@extends('layouts.app_clean')
 
@section('content')
<h2>Editar Bairro</h2>
@isset($bairro)
<form action="{{ route('bairros.update', $bairro) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Nome</label>
    <input type="text" name="nome" class="form-control" value="{{ old('nome', $bairro->nome) }}" required>

    <button class="btn btn-success mt-3">Atualizar</button>
</form>
@else
    <div class="alert alert-danger">Bairro não encontrado.</div>
@endisset
@endsection