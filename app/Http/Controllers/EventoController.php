<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Evento::with('localidad')->orderBy('fecha', 'asc');

        if ($request->filled('nombre')) {
            $query->where('nombre_evento', 'like', '%' . $request->nombre . '%');
        }
        if ($request->filled('idlocalidad')) {
            $query->where('idlocalidad', $request->idlocalidad);
        }
        if ($request->filled('fecha_desde')) {
            $query->where('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->where('fecha', '<=', $request->fecha_hasta);
        }
        if ($request->filled('periodo')) {
            if ($request->periodo === 'futuro') {
                $query->where('fecha', '>=', now()->toDateString());
            } elseif ($request->periodo === 'pasado') {
                $query->where('fecha', '<', now()->toDateString());
            }
        }

        $eventos = $query->get()->map(function ($evento) {
            return [
                'id'                => $evento->idevento,
                'nombre_evento'     => $evento->nombre_evento,
                'fecha'             => $evento->fecha->format('Y-m-d'),
                'fecha_formateada'  => $evento->fecha->locale('es')->isoFormat('D [de] MMMM [de] YYYY'),
                'idlocalidad'       => $evento->idlocalidad,
                'nombre_localidad'  => $evento->localidad->nombre_localidad,
                'emoji_localidad'   => $evento->localidad->emoji,
                'region'            => $evento->localidad->region,
                'dias_hasta_evento' => $evento->dias_hasta_evento,
                'es_pasado'         => $evento->es_pasado,
            ];
        });

        return response()->json($eventos);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'nombre_evento' => 'required|string|max:150',
            'fecha'         => 'required|date',
            'idlocalidad'   => 'required|exists:localidades,idlocalidad',
        ], [
            'nombre_evento.required' => 'El nombre del evento es obligatorio.',
            'nombre_evento.max'      => 'El nombre del evento no puede superar los 150 caracteres.',
            'fecha.required'         => 'La fecha del evento es obligatoria.',
            'fecha.date'             => 'La fecha debe tener un formato válido.',
            'idlocalidad.required'   => 'Debe seleccionar una localidad.',
            'idlocalidad.exists'     => 'La localidad seleccionada no existe.',
        ]);

        $evento = Evento::create($request->only('nombre_evento', 'fecha', 'idlocalidad'));
        $evento->load('localidad');

        return response()->json([
            'message' => 'Evento creado exitosamente.',
            'evento'  => [
                'id'                => $evento->idevento,
                'nombre_evento'     => $evento->nombre_evento,
                'fecha'             => $evento->fecha->format('Y-m-d'),
                'fecha_formateada'  => $evento->fecha->locale('es')->isoFormat('D [de] MMMM [de] YYYY'),
                'idlocalidad'       => $evento->idlocalidad,
                'nombre_localidad'  => $evento->localidad->nombre_localidad,
                'emoji_localidad'   => $evento->localidad->emoji,
                'dias_hasta_evento' => $evento->dias_hasta_evento,
                'es_pasado'         => $evento->es_pasado,
            ],
        ], 201);
    }

    public function show(Evento $evento): JsonResponse
    {
        $evento->load('localidad');
        return response()->json([
            'id'                => $evento->idevento,
            'nombre_evento'     => $evento->nombre_evento,
            'fecha'             => $evento->fecha->format('Y-m-d'),
            'idlocalidad'       => $evento->idlocalidad,
            'nombre_localidad'  => $evento->localidad->nombre_localidad,
            'emoji_localidad'   => $evento->localidad->emoji,
            'dias_hasta_evento' => $evento->dias_hasta_evento,
            'es_pasado'         => $evento->es_pasado,
        ]);
    }

    public function update(Request $request, Evento $evento): JsonResponse
    {
        $request->validate([
            'nombre_evento' => 'required|string|max:150',
            'fecha'         => 'required|date',
            'idlocalidad'   => 'required|exists:localidades,idlocalidad',
        ], [
            'nombre_evento.required' => 'El nombre del evento es obligatorio.',
            'fecha.required'         => 'La fecha del evento es obligatoria.',
            'idlocalidad.required'   => 'Debe seleccionar una localidad.',
            'idlocalidad.exists'     => 'La localidad seleccionada no existe.',
        ]);

        $evento->update($request->only('nombre_evento', 'fecha', 'idlocalidad'));
        $evento->load('localidad');

        return response()->json([
            'message' => 'Evento actualizado exitosamente.',
            'evento'  => [
                'id'                => $evento->idevento,
                'nombre_evento'     => $evento->nombre_evento,
                'fecha'             => $evento->fecha->format('Y-m-d'),
                'fecha_formateada'  => $evento->fecha->locale('es')->isoFormat('D [de] MMMM [de] YYYY'),
                'idlocalidad'       => $evento->idlocalidad,
                'nombre_localidad'  => $evento->localidad->nombre_localidad,
                'emoji_localidad'   => $evento->localidad->emoji,
                'dias_hasta_evento' => $evento->dias_hasta_evento,
                'es_pasado'         => $evento->es_pasado,
            ],
        ]);
    }

    public function destroy(Evento $evento): JsonResponse
    {
        $nombre = $evento->nombre_evento;
        $evento->delete();

        return response()->json([
            'message' => "El evento \"{$nombre}\" fue eliminado correctamente.",
        ]);
    }
}