@extends('layouts.fo')
 
@section('content')
    <h5>Info das Tarefas</h5>

    <p>{{$tasks->name}}</p>
    <p>{{$tasks->status}}</p>
    
@endsection