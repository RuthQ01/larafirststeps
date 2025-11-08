<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        return "Listado de Posts";
    }

    public function create() {
        return "Formulario de creación";
    }

    public function store(Request $request) {
        return "Guardando nuevo post";
    }
}
