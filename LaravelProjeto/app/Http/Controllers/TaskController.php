<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
Use App\Models\Task;

class TaskController extends Controller
{
  //query busca da base de dados  
 public function allTasksFunction() {
   
        $tasks = DB::table('tasks')

        ->join('users', 'tasks.user_id', 'users.id')
        ->select('tasks.name', 'tasks.description', 'tasks.due_at', 'tasks.status', 'tasks.id', 'users.name as username')
        ->get();

         return view("tasks.all_tasks", compact('tasks'));
 
        //dd($tasks->name);
 }

    public function viewTask($id){

        $tasks = DB::table('tasks')->where('id', $id)->first();

        return view('tasks.view_task', compact('tasks'));
    }


    public function deleteTask($id){

    $tasks = DB::table('tasks')->where('user_id', $id)->delete();

    $tasks =  DB::table('users')->where('id', $id)->delete();
 
    return back();
 
    }


    public function storeTask(Request $request){
        //dd($request->all());

        $request->validate([
            'name'=>'required|string|max:50',
            'user_id'=>'required|exists:users,id',
            
        ]);

        DB::table('tasks')->insert([
            'name' => $request->name,
            'user_id'=> $request->user_id,
            
        ]);

        return redirect()->route('tasks.all')->with('message', 'tarefa adicionada com sucesso!');
 
    }

    public function addTask(){
        $users = DB::table('users')
        ->select('users.name', 'users.id')
        ->get();

        //dd($users);


        return view('tasks.add_task', compact('users'));
    }



}
