<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtilController extends Controller
{
  
    public function welcomeFunction() {
        return view('welcome');
    }

    public function helloWorldFunction() {
    return "<h1>Olá mundo</h1>";
    }

    public function homeFunction(){

    $cesaeInfo = [
        'name'=>'Cesae',
        'address'=>'Rua Ciríaco Cardoso 186, 4150-212 Porto',
        'email'=>'cesae@cesae.pt'
    ];

     //Consulta a base de dados
    $class = 'SD';

    //consulta à bd select * from students
    $students = ['Luís', 'Afonso', 'Eduarda', 'Joaquim'];

    return view('utils.homepage', compact('class', 'students', 'cesaeInfo'));
    }


    public function testeVariaveisFunction() {
    //ir à base de dados buscar o login com select * from users where name='Sara';
    $name ='Sara';
    //reatribuir valores à variável name
    $name = 'Margarida'; 
    return "<h5>Variáveis $name </h5>";
    }

    public function fallbackFunction(){
    return view('utils.fallback');
    }


    

}
