<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    
public function allBooks() {
        return view('books.all_books');
    }

public function addBooks() {
        return view('books.add_books');
    }

public function storeBooks() {

    }





}
