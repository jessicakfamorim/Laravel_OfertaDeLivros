@extends('layouts.fo')

@section('content')

<h4>Oferta de Livros para o Verao</h4>

<table class="table">
    <thead>
        <tr>
            <th scope="col">ID</th>
            <th scope="col">Nome do Livro</th>
            <th scope="col">Valor Previsto</th>
            <th scope="col">User</th>
            <th scope="col">Diferença (estimado - pago)</th>
            <th scope="col">Ações</th>   
        </tr>
    </thead>


    <tbody>
        @foreach ($books as $book)
        <tr>
            <th scope="row">{{$book->id}}</th>
            <td>{{$book->name}}</td>
            <td>{{$book->estimated_price}}</td>
            <td>{{$book->username}}</td>
            <td>{{$book->estimated_price - ($book->paid_price ?? 0)}}€</td>

        <td>      
          <a href="{{ route('books.view', $book->id) }}" class="btn btn-info">Ver</a>
          <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary">Editar</a>
          <a href="{{ route('books.delete', $book->id) }}" class="btn btn-danger" onclick="return confirm('Tem a certeza?')">Apagar</a>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection