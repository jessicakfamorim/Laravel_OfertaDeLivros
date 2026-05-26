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

    @foreach ($tasks as $task)
    <tr>
      <th scope="row">{{$task->id}}</th>
      <td>{{$task->name}}</td>
      <td>{{$task->description}}</td>


      <td>

        {{--@if ($task->status == 1)
        concluido
        @else
        em execucao
        @endif--}}

        {{$task->status == 1 ? 'concluido': 'execucao'}}

      </td>
      <td>{{$task->due_at}}</td>
      <td>{{$task->username}}</td>

      <td><a href="{{ route('tasks.view', $task->id )}}" class="btn btn-info">Ver</a></td>
      <td>
        <a href="{{ route('tasks.delete', $task->id) }}" class="btn btn-danger">
          Apagar
        </a>
      </td>
    </tr>
    @endforeach

  </tbody>
</table>




@endsection