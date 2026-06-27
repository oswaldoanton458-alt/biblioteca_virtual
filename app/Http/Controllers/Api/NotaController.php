<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notas;
use Illuminate\Http\Request;

class NotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Notas::all(),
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
            'tipo_evaluacion' => 'required|max:50',
            'calificacion' => 'required|numeric|min:0|max:20',
            'fecha_registro' => 'nullable|date',
        ]);

        $nota = Notas::create($request->all());

        return response()->json([
            'message' => 'Nota registrada correctamente',
            'data' => $nota
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $nota = Notas::find($id);

        if (!$nota) {
            return response()->json([
                'message' => 'Nota no encontrada'
            ], 404);
        }

        return response()->json($nota);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $nota = Notas::find($id);

        if (!$nota) {
            return response()->json([
                'message' => 'Nota no encontrada'
            ], 404);
        }

        $request->validate([
            'matricula_id' => 'required|exists:matriculas,id',
            'tipo_evaluacion' => 'required|max:50',
            'calificacion' => 'required|numeric|min:0|max:20',
            'fecha_registro' => 'nullable|date',
        ]);

        $nota->update($request->all());

        return response()->json([
            'message' => 'Nota actualizada correctamente',
            'data' => $nota
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $nota = Notas::find($id);

        if (!$nota) {
            return response()->json([
                'message' => 'Nota no encontrada'
            ], 404);
        }

        $nota->delete();

        return response()->json([
            'message' => 'Nota eliminada correctamente'
        ]);
    }
}
