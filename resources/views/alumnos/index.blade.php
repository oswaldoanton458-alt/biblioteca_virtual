@extends('layouts.dashboard')

@section('titulo', 'Alumnos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Gestión de Alumnos</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalAlumno" onclick="limpiarModal()">
        <i class="bi bi-plus-circle"></i> Nuevo Alumno
    </button>
</div>

@include('alumnos.tabla')
@include('alumnos.modal')
@endsection

@section('scripts')
@include('alumnos.scripts')
@endsection
