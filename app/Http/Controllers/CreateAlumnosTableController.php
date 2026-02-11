<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class AlumnosController extends Controller
{
    public function index()
    {
        return Inertia::render('Alumnos/Index');
    }

    public function create()
    {
        return Inertia::render('Alumnos/Create');
    }

    public function edit($id)
    {
        // Más adelante cargarás el alumno aquí
        return Inertia::render('Alumnos/Edit', [
            'alumnoId' => $id,  // temporal, para que sepas cuál editar
        ]);
    }
}