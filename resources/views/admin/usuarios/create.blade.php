@extends('layouts.app')

@section('title', 'Cadastro de Usuario')

@section('content')

<form action="{{ route('cadastrar.usuario') }}" method="POST">
    @csrf

    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="nome">Nome</label>
            <input type="text" name="nome" id="nome" class="form-control" placeholder="Nome">
            @error('nome')
            <span class="">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="form-group col-md-6">
            <label for="cpf">cpf</label>
            <input type="text" name="cpf" class="form-control" id="cpf" placeholder="CPF">
            @error('cpf')
            <span class="">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="form-group">
            <label for="matricula">Matricula</label>
            <input type="text" class="form-control" name="matricula" id="matricula" placeholder="Matricula">
            @error('matricula')
            <span class="">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

        <div class="form-group col-md-4">
            <label for="is_admin">Privilégios</label>
            <select id="is_admin" class="form-control" required>

                <option selected value="0">Usuario</option>
                <option value="1">Administrador</option>
            </select>
        </div>

        <div class="form-group col-md-6">
            <label for="password">Senha</label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Senha">
            @error('password')
            <span class="">
                <strong>{{ $message }}</strong>
            </span>
            @enderror
        </div>

    </div>
    <button type="submit" class="btn btn-primary">Enviar</button>
</form>

@if (session('status'))
<span class="danger">
    <strong>{{ session('status') }}</strong>
</span>
@endif

@endsection