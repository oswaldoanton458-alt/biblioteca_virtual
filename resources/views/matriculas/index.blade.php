@extends('layouts.dashboard')

@section('titulo', 'Matrículas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-clipboard-check"></i> Gestión de Matrículas</h2>
    <button class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalMatricula" onclick="limpiarModalMatricula()">
        <i class="bi bi-plus-circle"></i> Nueva Matrícula
    </button>
</div>

@include('matriculas.tabla')
@include('matriculas.modal')
@endsection

@section('scripts')
@include('matriculas.scripts')
@endsection
