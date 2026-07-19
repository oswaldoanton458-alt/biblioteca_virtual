@extends('layouts.dashboard')

@section('titulo', 'Cursos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-journal-bookmark"></i> Gestión de Cursos</h2>
    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalCurso" onclick="limpiarModalCurso()">
        <i class="bi bi-plus-circle"></i> Nuevo Curso
    </button>
</div>

@include('cursos.tabla')
@include('cursos.modal')
@endsection

@section('scripts')
@include('cursos.scripts')
@endsection
