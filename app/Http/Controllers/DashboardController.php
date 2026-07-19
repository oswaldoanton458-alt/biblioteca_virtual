<?php

namespace App\Http\Controllers;

use App\Models\Alumnos;
use App\Models\Profesores;
use App\Models\Cursos;
use App\Models\Matriculas;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('dashboard', [
            'totalAlumnos'    => Alumnos::count(),
            'totalProfesores' => Profesores::count(),
            'totalCursos'     => Cursos::count(),
            'totalMatriculas' => Matriculas::count(),
        ]);
    }

    public function alumnos()
    {
        return view('alumnos.index');
    }

    public function profesores()
    {
        return view('profesores.index');
    }

    public function cursos()
    {
        return view('cursos.index');
    }

    public function matriculas()
    {
        return view('matriculas.index');
    }
}