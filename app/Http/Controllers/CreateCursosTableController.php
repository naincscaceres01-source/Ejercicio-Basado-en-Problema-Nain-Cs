<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class CursosController extends Controller
{
    public function index()
    {
        return Inertia::render('Cursos/Index');
    }

    public function create()
    {
        return Inertia::render('Cursos/Create');
    }

    public function edit($id)
    {
        return Inertia::render('Cursos/Edit', [
            'cursoId' => $id,
        ]);
    }
}