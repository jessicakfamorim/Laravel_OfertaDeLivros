@extends('layouts.fo')

@section('content')

<h4>Adicionar livros para o Verão</h4>

<form method="POST" action="{{route('books.store')}}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nome do Livro</label>
        <input name="name" required type="text" class="form-control" value="{{ old('name') }}">
        @error('name')
        <p class="text-danger"> Nome do livro inválido </p>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Preço Estimado</label>
        <input name="estimated_price" required type="number" step="0.01" class="form-control">
        @error('estimated_price')
        <p class="text-danger">O preço estimado é obrigatório</p>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Preço Pago</label>
        <input name="paid_price" type="number" step="0.01" class="form-control">
    </div>

    <div class="mb-3">
        <label for="user-select">Atribuir a um utilizador:</label>
        <select name="user_id" id="user-select" class="form-control" required>
            <option value="">-- Escolha um utilizador --</option>
            @foreach ($users as $user)
            <option value="{{$user->id}}">{{$user->name}}</option>
            @endforeach
        </select>

        @error('user_id')
        <p class="text-danger"> Seleção de utilizador inválida </p>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Registar Livro</button>
</form>


@endsection