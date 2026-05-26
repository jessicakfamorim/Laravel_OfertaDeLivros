<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    
public function allBooks() {

    $books = DB::table('books')
    ->join('users', 'books.user_id', '=', 'users.id')
    ->select('books.*', 'users.name as username')
    ->get();

        return view('books.all_books', compact('books'));
    }


public function addBooks() {

    $users = User::all();

        return view('books.add_books', compact('users'));
    }


public function storeBooks(Request $request) {
    $request->validate([
        'name' => 'required',
        'estimated_price' => 'required|numeric',
        'user_id' => 'required'
    ]);

    Book::insert([
        'name' => $request->name,
        'estimated_price' => $request->estimated_price,
        'paid_price' => $request->paid_price,
        'user_id' => $request->user_id
    ]);

    return redirect()->route('books.all')->with('message', 'Livro adicionado com sucesso!');
    }


    public function deleteBook($id) {
        Book::where('id', $id)->delete();
        return back();
    }

    public function view($id) {

    $book = DB::table('books')
        ->join('users', 'books.user_id', '=', 'users.id')
        ->select('books.*', 'users.name as username', 'users.email as user_email')
        ->where('books.id', $id)
        ->first();

    return view('books.view_book', compact('book'));
}

public function edit($id) {
    $book = Book::where('id', $id)->first(); 
    $users = User::all(); 

    return view('books.edit_book', compact('book', 'users'));
}


public function update(Request $request, $id) {
    $request->validate([
        'name' => 'required',
        'estimated_price' => 'required|numeric',
        'user_id' => 'required'
    ]);

    Book::where('id', $id)->update([
        'name' => $request->name,
        'estimated_price' => $request->estimated_price,
        'paid_price' => $request->paid_price,
        'user_id' => $request->user_id
    ]);

    return redirect()->route('books.all')->with('message', 'Livro atualizado com sucesso!');
}



}
