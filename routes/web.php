<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnosController;
use App\Http\Controllers\CarrerasController;
use App\Http\Controllers\CursosController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('alumnos')->name('alumnos.')->group(function () {
        Route::get('/', [AlumnosController::class, 'index'])->name('index');
        Route::get('/create', [AlumnosController::class, 'create'])->name('create');
        Route::get('/{alumno}/edit', [AlumnosController::class, 'edit'])->name('edit');
    });

    Route::prefix('carreras')->name('carreras.')->group(function () {
        Route::get('/', [CarrerasController::class, 'index'])->name('index');
        Route::get('/create', [CarrerasController::class, 'create'])->name('create');
        Route::get('/{carrera}/edit', [CarrerasController::class, 'edit'])->name('edit');
    });

    Route::prefix('cursos')->name('cursos.')->group(function () {
        Route::get('/', [CursosController::class, 'index'])->name('index');
        Route::get('/create', [CursosController::class, 'create'])->name('create');
        Route::get('/{curso}/edit', [CursosController::class, 'edit'])->name('edit');
    });
});

require __DIR__.'/auth.php';