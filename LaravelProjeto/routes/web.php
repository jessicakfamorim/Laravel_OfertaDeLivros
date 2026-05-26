<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UtilController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
 
 
 
Route::get('/', [UtilController::class, 'welcomeFunction'])->name('welcome_route_name');
 
//hello world: primeira rota
Route::get('/hello', [UtilController::class, 'helloWorldFunction'] );
 
/*primeira view */
Route::get('/home', [UtilController::class, 'homeFunction'])->name('homepage');


/*//Ex01 - Users
Route::get('/add_user', function (){    //caminho que aparece no browser
    return view('users.add_user');        //informacao correspondente a onde ele vai buscar a parte visual 
})->name('users.add');                    //nome da rota, o que vamos chamar em qualquer sitio.
*/
Route::get('/add_user', [UserController::class, 'addUser'])->name('users.add');

Route::get('/all_users', [UserController::class, 'allUsers'])->name('users.all');

/* Rota com variáveis */
Route::get('/testevariaveis', [UtilController::class, 'testeVariaveisFunction'])->name('testevariaveis');

/* Rota com parametros */
Route::get('/parametros/{name}', function ($name) {
    return "<h1>Olá $name </h1>";
});

//rota com parametros que carrega a ficha de cada user
Route::get('/view_user/{id}', [UserController::class, 'viewUser'])->name('users.view');

Route::get('/delete_user/{id}', [UserController::class, 'deleteUser'])->name('users.delete');


Route::get('/view_task/{id}', [TaskController::class, 'viewTask'])->name('tasks.view');

Route::get('/delete_task/{id}', [TaskController::class, 'deleteTask'])->name('tasks.delete');
 
//rota que recebe os dados do formulário e os insere na base de dados
Route::post('/store_user', [UserController::class, 'storeUser'])->name('users.store');

//TASKS
Route::get('/all_tasks', [TaskController::class, 'allTasksFunction'])->name('tasks.all');

Route::get('/add_task', [TaskController::class, 'addTask'])->name('tasks.add');

Route::post('/store_tasks', [TaskController::class, 'storeTask'])->name('tasks.store');

//BOOKS
Route::get('/all_books', [BookController::class, 'allBooks'])->name('books.all');

Route::get('/add_books', [BookController::class, 'addBooks'])->name('books.add');

Route::post('/add_books', [BookController::class, 'storeBooks'])->name('books.store');

Route::get('/view_book/{id}', [BookController::class, 'view'])->name('books.view');

Route::get('/edit_book/{id}', [BookController::class, 'edit'])->name('books.edit');

Route::get('/delete_book/{id}', [BookController::class, 'deleteBook'])->name('books.delete');

Route::post('/update_book/{id}', [BookController::class, 'update'])->name('books.update');


//Route de erro
Route::fallback([UtilController::class, 'fallbackFunction']);
 
