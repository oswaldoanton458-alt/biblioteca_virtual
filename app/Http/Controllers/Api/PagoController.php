<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pagos;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(
            Pagos::all(),
            200
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'concepto' => 'required|max:100',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'estado' => 'required|in:pagado,pendiente',
        ]);

        $pago = Pagos::create($request->all());

        return response()->json([
            'message' => 'Pago registrado correctamente',
            'data' => $pago
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pago = Pagos::find($id);

        if (!$pago) {
            return response()->json([
                'message' => 'Pago no encontrado'
            ], 404);
        }

        return response()->json($pago);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pago = Pagos::find($id);

        if (!$pago) {
            return response()->json([
                'message' => 'Pago no encontrado'
            ], 404);
        }

        $request->validate([
            'alumno_id' => 'required|exists:alumnos,id',
            'concepto' => 'required|max:100',
            'monto' => 'required|numeric|min:0',
            'fecha_pago' => 'nullable|date',
            'estado' => 'required|in:pagado,pendiente',
        ]);

        $pago->update($request->all());

        return response()->json([
            'message' => 'Pago actualizado correctamente',
            'data' => $pago
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pago = Pagos::find($id);

        if (!$pago) {
            return response()->json([
                'message' => 'Pago no encontrado'
            ], 404);
        }

        $pago->delete();

        return response()->json([
            'message' => 'Pago eliminado correctamente'
        ]);
    }
}
