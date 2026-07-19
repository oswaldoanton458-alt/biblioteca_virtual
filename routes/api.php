<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AlumnoController;
use App\Http\Controllers\Api\CursoController;
use App\Http\Controllers\Api\HorarioController;
use App\Http\Controllers\Api\MatriculaController;
use App\Http\Controllers\Api\ProfesorController;
use App\Http\Controllers\Api\NotaController;
use App\Http\Controllers\Api\AsistenciaController;
use App\Http\Controllers\Api\PagoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API funcionando'
    ]);
});

Route::apiResource('alumnos', AlumnoController::class);
Route::apiResource('cursos', CursoController::class);
Route::apiResource('horarios', HorarioController::class);
Route::apiResource('matriculas', MatriculaController::class);
Route::apiResource('profesores', ProfesorController::class);
Route::apiResource('notas', NotaController::class);
Route::apiResource('asistencias', AsistenciaController::class);
Route::apiResource('pagos', PagoController::class);