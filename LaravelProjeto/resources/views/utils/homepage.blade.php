@extends('layouts.fo')

@section('content')

<h4>Bem vido a aplicaçao de Servidor!</h4>

@if($class)
<h3>Olá turma {{$class}}</h3>

<ul>
    @foreach($students as $item)
<li>{{$item}}</li>
    @endforeach 
    
</ul>

<ul>
    <li>Nome da instituiçao: {{$cesaeInfo['name']}}.</li>
    <li>Email: {{$cesaeInfo['email']}}</li>
    <li>Morada: {{$cesaeInfo['address']}}</li>
</ul>

@endif

<img src="{{asset('images/Mini-computador.jpg')}}" alt="" srcset="">

<ul>
    <li><a href="{{route('welcome_route_name')}}">Welcome</a></li>
    <li><a href="{{route('testevariaveis')}}">Variáveis</a></li>
    <li><a href="{{route('users.add')}}">Adicionar utilizador</a></li>
    <li><a href="{{route('users.all')}}">Todos os Utilizadores</a></li>
    <li><a href="{{route('tasks.all')}}">Todas as Tarefas</a></li>
    <li><a href="{{route('tasks.add')}}">Adicionar Tarefa</a></li>
    <li><a href="{{route('books.all')}}">Oferta de Livros para o Verão</a></li>
    <li><a href="{{route('books.store')}}">Adicionar Livro</a></li>
</ul>



@endsection