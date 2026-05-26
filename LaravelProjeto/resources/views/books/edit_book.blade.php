@extends('layouts.fo')

@section('content')

<h4>Editar Livro: {{ $book->name }}</h4>

<form method="POST" action="{{ route('books.update', $book->id) }}">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nome do Livro</label>
        <input name="name" required type="text" class="form-control" value="{{ $book->name }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Preço Estimado (€)</label>
        <input name="estimated_price" required type="number" step="0.01" class="form-control" value="{{ $book->estimated_price }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Preço Pago (€)</label>
        <input name="paid_price" type="number" step="0.01" class="form-control" value="{{ $book->paid_price }}">
    </div>

    <div class="mb-3">
        <label>Alterar Utilizador Responsável:</label>
        <select name="user_id" class="form-control" required>
            @foreach ($users as $user)
            <option value="{{ $user->id }}" {{ $user->id == $book->user_id ? 'selected' : '' }}>
                {{ $user->name }}
            </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Alterações</button>
    <a href="{{ route('books.all') }}" class="btn btn-secondary">Cancelar</a>
</form>

@endsection