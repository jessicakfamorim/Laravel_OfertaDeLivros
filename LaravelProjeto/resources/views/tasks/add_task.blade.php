@extends('layouts.fo')
 
@section('content')
    <h4>Aqui podes adicionar tarefas!</h4>
    <form method="POST" action="{{route('tasks.store')}}">
    @csrf
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Tarefa</label>
            <input name="name" required type="text" class="form-control" id="idname" aria-describedby="emailHelp">
            @error('name')
                <p> Tarefa inválida ou inexistente </p>
            @enderror
        </div>
 
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label"></label>
            <label for="pet-select">Escolha um utilizador:</label>

            <select name="user_id" id="user-select">
                <option value="">--Please choose an option--</option>
                @foreach ($users as $user)
                    <option value="{{$user->id}}">{{$user->name}}</option>
                @endforeach
            </select>          

             @error('user_id')
                <p> ID inválido ou inexistente </p>
            @enderror
        </div>
 
        <button type="submit" class="btn btn-primary">Registar</button>
    </form>
@endsection