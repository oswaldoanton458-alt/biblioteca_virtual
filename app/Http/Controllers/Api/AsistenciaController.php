<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Asistencias;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Asistencias::all(),
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'matricula_id' => 'required|exists:matriculas,id',
            'horario_id' => 'required|exists:horarios,id',
            'fecha' => 'required|date',
            'estado' => 'required|in:presente,tardanza,ausente',
        ]);

        $asistencia = Asistencias::create($request->all());

        return response()->json([
            'message' => 'Asistencia registrada correctamente',
            'data' => $asistencia
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $asistencia = Asistencias::find($id);

        if (!$asistencia) {
            return response()->json([
                'message' => 'Asistencia no encontrada'
            ], 404);
        }

        return response()->json($asistencia);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $asistencia = Asistencias::find($id);

        if (!$asistencia) {
            return response()->json([
                'message' => 'Asistencia no encontrada'
            ], 404);
        }

        $request->validate([
            'matricula_id' => 'required|exists:matriculas,id',
            'horario_id' => 'required|exists:horarios,id',
            'fecha' => 'required|date',
            'estado' => 'required|in:presente,tardanza,ausente',
        ]);

        $asistencia->update($request->all());

        return response()->json([
            'message' => 'Asistencia actualizada correctamente',
            'data' => $asistencia
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $asistencia = Asistencias::find($id);

        if (!$asistencia) {
            return response()->json([
                'message' => 'Asistencia no encontrada'
            ], 404);
        }

        $asistencia->delete();

        return response()->json([
            'message' => 'Asistencia eliminada correctamente'
        ]);
    }
}
