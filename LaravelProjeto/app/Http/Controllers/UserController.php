<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;



class UserController extends Controller
{

    public function addUser()
    {
        return view('users.add_user');
    }

    public function allUsers()
    {


        //ir a base de daddos buscar o responsael pela gestao
        $contactInfo = [
            'name' => 'Márcia',
            'email' => 'marcia@gmail.com'
        ];

        $contacts = [
            ['id' => 1, 'name' => 'Sara', 'email' => 'sara@cesae.pt'],
            ['id' => 2, 'name' => 'Bruno', 'email' => 'bruno@cesae.pt'],
            ['id' => 3, 'name' => 'Marcia', 'email' => 'sara@cesae.pt'],
        ];


        //oficialmente dados da base de dados
        //$usersFromBD = Db::table('users')
        //->whereNull('address')
        //->whereNull('address')
        //->get();

        //debug
        //dd($usersFromBD);



        //query usando model 
        $usersFromBD = User::get();




        //dd($contactInfo);
        //debug
        //var_dump($contactInfo['name']);

        return view('users.all_users', compact('contactInfo', 'contacts', 'usersFromBD'));
    }


    public function viewUser($id){

        $user = DB::table('users')->where('id', $id)->first();

        return view('users.view', compact('user'));
    }


    public function deleteUser($id){

    DB::table('tasks')->where('user_id', $id)->delete();

    DB::table('books')->where('user_id', $id)->delete();

    DB::table('users')->where('id', $id)->delete();
 
    return back();
 
    }

    public function storeUser(Request $request){
        //dd($request->all());

        $request->validate([
            'name'=>'required|string|max:50',
            'email'=>'required|email|unique:users',
            'password'=>'min:8|required'
        ]);

        User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('users.all')->with('message', 'user adicionado com sucesso!');
 
    } 
}
