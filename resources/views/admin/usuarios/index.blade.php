@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="container">

    <div class="button">
        <a class="btn btn-succes" href="{{ route('novo.usuario')}}"></a>
    </div>

    <table class="table table-striped">]
        <thead>
            <tr>
                <th scope="col"> Nome</th>
                <th scope="col"> Cpf</th>
                <th scope="col"> Matricula</th>
                <th scope="col"> Ação</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)

            @endforeach
            <tr>
                <td>{{ $usuario->name }}</td>
                <td>{{ $usuario->cpf }}</td>
                <td>{{ $usuario->matricula }}</td>
                <td>
                    <button class="btn btn-warning" onclick="{{ route('usuarios.editar') }}"> Editar </button>
                    <button class="btn btn-danger"> Deletar </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection