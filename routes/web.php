<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

// Dashboard principal
Route::get('/home', [DashboardController::class, 'index'])->name('dashboard');

// Rutas web para cada entidad (vistas Blade)
Route::get('/alumnos',    [DashboardController::class, 'alumnos'])->name('dashboard.alumnos');
Route::get('/profesores', [DashboardController::class, 'profesores'])->name('dashboard.profesores');
Route::get('/cursos',     [DashboardController::class, 'cursos'])->name('dashboard.cursos');
Route::get('/matriculas', [DashboardController::class, 'matriculas'])->name('dashboard.matriculas');