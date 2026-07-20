@extends('layouts.dashboard')

@section('titulo', 'Dashboard')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
    <span class="text-muted">Bienvenido, {{ Auth::user()->name }}</span>
</div>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Alumnos</h6>
                    <h2 class="mt-2 mb-0">{{ $totalAlumnos }}</h2>
                </div>
                <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('dashboard.alumnos') }}" class="text-white text-decoration-none">
                    Ver detalle <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Profesores</h6>
                    <h2 class="mt-2 mb-0">{{ $totalProfesores }}</h2>
                </div>
                <i class="bi bi-person-badge" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('dashboard.profesores') }}" class="text-white text-decoration-none">
                    Ver detalle <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Cursos</h6>
                    <h2 class="mt-2 mb-0">{{ $totalCursos }}</h2>
                </div>
                <i class="bi bi-journal-bookmark" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('dashboard.cursos') }}" class="text-white text-decoration-none">
                    Ver detalle <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="card-title mb-0">Matrículas</h6>
                    <h2 class="mt-2 mb-0">{{ $totalMatriculas }}</h2>
                </div>
                <i class="bi bi-clipboard-check" style="font-size: 3rem; opacity: 0.5;"></i>
            </div>
            <div class="card-footer bg-transparent border-0">
                <a href="{{ route('dashboard.matriculas') }}" class="text-white text-decoration-none">
                    Ver detalle <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection