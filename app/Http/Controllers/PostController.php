<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    function index(){

        return Post::all();
    }

    function store(Request $request){

        

        //$request contém os dados recebidos pelo router
        dump($request); //inspecionar o que tem dentro da variável request

        //Gravar no meu banco de dados
        //Através do Model

        return "Gravado e retornado";
    }

}
