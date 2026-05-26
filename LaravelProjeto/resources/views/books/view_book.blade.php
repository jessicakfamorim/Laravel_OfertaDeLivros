@extends('layouts.fo')

@section('content')

    <h5>Info do Livro</h5>

    <p><strong>Nome:</strong> {{ $book->name }}</p>
    <p><strong>Preço Estimado:</strong> {{ $book->estimated_price }}€</p>
    <p><strong>Preço Pago:</strong> {{ $book->paid_price ?? 'Ainda não pago' }}</p>

    <hr>

    <h5>Info do User Responsável</h5>
    <p><strong>Nome:</strong> {{ $book->username }}</p>
    <p><strong>Email:</strong> {{ $book->user_email }}</p>

    <a href="{{ route('books.all') }}" class="btn btn-secondary">Voltar à Lista</a>

@endsection