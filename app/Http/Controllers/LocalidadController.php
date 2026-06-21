<?php

namespace App\Http\Controllers;

use App\Models\Localidad;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LocalidadController extends Controller
{
    /**
     * Listar todas las localidades (para el <select> de Vue)
     */
    public function index(): JsonResponse
    {
        $localidades = Localidad::orderBy('nombre_localidad')->get()->map(function ($loc) {
            return [
                'id' => $loc->idlocalidad,
                'nombre_localidad' => $loc->nombre_localidad,
                'region'           => $loc->region,
                'emoji'            => $loc->emoji,
                'label'            => $loc->emoji . ' ' . $loc->nombre_localidad,
            ];
        });

        return response()->json($localidades);
    }

    /**
     * Crear nueva localidad
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre_localidad' => 'required|string|max:100|unique:localidades,nombre_localidad',
            'region'           => 'nullable|string|in:central,este,sur,norte',
        ], [
            'nombre_localidad.required' => 'El nombre de la localidad es obligatorio.',
            'nombre_localidad.unique'   => 'Ya existe una localidad con ese nombre.',
        ]);

        $localidad = Localidad::create($request->only('nombre_localidad', 'region'));

        return response()->json([
            'message'   => 'Localidad creada exitosamente.',
            'localidad' => [
                'id'               => $localidad->id,
                'nombre_localidad' => $localidad->nombre_localidad,
                'region'           => $localidad->region,
                'emoji'            => $localidad->emoji,
                'label'            => $localidad->emoji . ' ' . $localidad->nombre_localidad,
            ],
        ], 201);
    }
}
