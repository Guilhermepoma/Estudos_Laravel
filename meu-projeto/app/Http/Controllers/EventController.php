<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $nome = "Guilherme";
        $idade = 30;

        $arr = [1, 2, 3, 4, 5];

        $nome = ["Guilherme", "João", "Maria"];

        return view('welcome', ['nome' => $nome, 'idade' => $idade, 'arr' => $arr]);
    }

    public function create()
    {
        return view('events.create');
    }
}
