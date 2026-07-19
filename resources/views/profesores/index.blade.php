@extends('layouts.dashboard')

@section('titulo', 'Profesores')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-badge"></i> Gestión de Profesores</h2>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProfesor" onclick="limpiarModalProfesor()">
        <i class="bi bi-plus-circle"></i> Nuevo Profesor
    </button>
</div>

@include('profesores.tabla')
@include('profesores.modal')
@endsection

@section('scripts')
@include('profesores.scripts')
@endsection
