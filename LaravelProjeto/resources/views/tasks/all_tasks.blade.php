@extends('layouts.fo')

@section('content')

<h4>Todas as Tarefas</h4>

<table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Nome</th>
      <th scope="col">Descricao da Tarefa</th>
      <th scope="col">Status</th>
      <th scope="col">Data Conclusao</th>
      <th>Nome do User</th>
  
    </tr>
  </thead>

  <tbody>
    
    @foreach ($tasks as $tasks)
    <tr>
      <th scope="row">{{$tasks->id}}</th>
      <td>{{$tasks->name}}</td>
      <td>{{$tasks->description}}</td>
     
      
      <td> 
        
     {{--@if ($tasks->status == 1)
        concluido
        @else
        em execucao
        @endif--}}

        {{$tasks->status == 1 ? 'concluido': 'execucao'}}

      </td>
      <td>{{$tasks->due_at}}</td>
      <td>{{$tasks->username}}</td>

       <td><a href="{{ route('tasks.view', $tasks->id )}}" class="btn btn-info">Ver</a></td>
      <td><a href="{{ route('tasks.delete', $tasks->id) }}" class="btn btn-danger">Apagar</a></td>
      </tr>
      @endforeach
    
  </tbody>
</table>




@endsection