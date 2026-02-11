<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class CarrerasController extends Controller
{
    public function index()
    {
        return Inertia::render('Carreras/Index');
    }

    public function create()
    {
        return Inertia::render('Carreras/Create');
    }

    public function edit($id)
    {
        return Inertia::render('Carreras/Edit', [
            'carreraId' => $id,
        ]);
    }
}