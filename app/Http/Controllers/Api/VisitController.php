<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitRequest;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VisitController extends Controller
{
    // Listar todas las visitas
    public function index()
    {
        $visits = Visit::all();
        return response()->json([
            'success' => true,
            'data' => $visits
        ]);
    }

    // Mostrar una visita específica
    public function show($id)
    {
        $visit = Visit::find($id);
        
        if (!$visit) {
            return response()->json([
                'success' => false,
                'message' => 'Visit not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $visit
        ]);
    }

    // Crear nueva visita
    public function store(VisitRequest $request)
{
    $visit = Visit::create($request->validated());
    return response()->json([
        'success' => true,
        'data' => $visit,
        'message' => 'Visit created successfully'
    ], 201);
}

    // Actualizar visita
    public function update(Request $request, $id)
    {
        $visit = Visit::find($id);
        
        if (!$visit) {
            return response()->json([
                'success' => false,
                'message' => 'Visit not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $visit->update($request->all());

        return response()->json([
            'success' => true,
            'data' => $visit,
            'message' => 'Visit updated successfully'
        ]);
    }

    // Eliminar visita
    public function destroy($id)
    {
        $visit = Visit::find($id);
        
        if (!$visit) {
            return response()->json([
                'success' => false,
                'message' => 'Visit not found'
            ], 404);
        }

        $visit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Visit deleted successfully'
        ]);
    }
}