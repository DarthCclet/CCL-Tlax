<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\CategoriaActividad;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ActivitiesController extends Controller
{
    public function index()
    {
        $pageTitle = 'Actividades';
        return view('AuthUser.pages.admin.activities', compact('pageTitle'));
    }

    public function getActividades()
    {
        try {
            $actividades = Actividad::with(['categoria', 'usuario'])
                ->orderBy('fecha_evento', 'desc')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($actividad) {
                    return [
                        'id' => $actividad->id,
                        'titulo' => $actividad->titulo,
                        'descripcion' => $actividad->descripcion,
                        'ubicacion' => $actividad->ubicacion,
                        'fecha_evento' => Carbon::parse($actividad->fecha_evento)->format('Y-m-d'),
                        'fecha_evento_formato' => Carbon::parse($actividad->fecha_evento)->format('d/m/Y'),
                        'fotografia' => $actividad->fotografia,
                        'fotografia_url' => $actividad->fotografia_url,
                        'video_url' => $actividad->video_url,
                        'categoria' => [
                            'id' => $actividad->categoria->id,
                            'nombre' => $actividad->categoria->nombre,
                            'color' => $actividad->categoria->color,
                        ],
                        'usuario' => [
                            'id' => $actividad->usuario->id,
                            'name' => $actividad->usuario->name,
                        ],
                        'status' => $actividad->status,
                        'created_at' => $actividad->created_at->format('d/m/Y H:i'),
                    ];
                });

            return response()->json($actividades);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener actividades'], 500);
        }
    }

    public function show($id)
    {
        try {
            $actividad = Actividad::with(['categoria', 'usuario'])->findOrFail($id);

            return response()->json([
                'id' => $actividad->id,
                'titulo' => $actividad->titulo,
                'descripcion' => $actividad->descripcion,
                'ubicacion' => $actividad->ubicacion,
                'fecha_evento' => Carbon::parse($actividad->fecha_evento)->format('Y-m-d'),
                'fotografia' => $actividad->fotografia,
                'fotografia_url' => $actividad->fotografia_url,
                'video_url' => $actividad->video_url,
                'categoria_id' => $actividad->categoria_id,
                'categoria' => [
                    'id' => $actividad->categoria->id,
                    'nombre' => $actividad->categoria->nombre,
                    'color' => $actividad->categoria->color,
                ],
                'usuario' => [
                    'id' => $actividad->usuario->id,
                    'name' => $actividad->usuario->name,
                ],
                'status' => $actividad->status,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Actividad no encontrada'], 404);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'ubicacion' => 'required|string|max:150',
            'fecha_evento' => 'required|date',
            'categoria_id' => 'required|exists:categorias_actividades,id',
            'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
        ], [
            'titulo.required' => 'El título es obligatorio',
            'descripcion.required' => 'La descripción es obligatoria',
            'ubicacion.required' => 'La ubicación es obligatoria',
            'fecha_evento.required' => 'La fecha del evento es obligatoria',
            'categoria_id.required' => 'La categoría es obligatoria',
            'fotografia.image' => 'El archivo debe ser una imagen',
            'fotografia.max' => 'La imagen no debe pesar más de 2MB',
            'video_url.url' => 'La URL del video no es válida',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->except('fotografia');
            $data['user_id'] = Auth::id();

            if ($request->hasFile('fotografia')) {
                $file = $request->file('fotografia');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('actividades', $filename, 'public');
                $data['fotografia'] = $path;
            }

            $actividad = Actividad::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Actividad registrada exitosamente',
                'actividad' => $actividad->load(['categoria', 'usuario'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear la actividad'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:200',
            'descripcion' => 'required|string',
            'ubicacion' => 'required|string|max:150',
            'fecha_evento' => 'required|date',
            'categoria_id' => 'required|exists:categorias_actividades,id',
            'fotografia' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
        ], [
            'titulo.required' => 'El título es obligatorio',
            'descripcion.required' => 'La descripción es obligatoria',
            'ubicacion.required' => 'La ubicación es obligatoria',
            'fecha_evento.required' => 'La fecha del evento es obligatoria',
            'categoria_id.required' => 'La categoría es obligatoria',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $actividad = Actividad::findOrFail($id);
            $data = $request->except('fotografia');

            if ($request->hasFile('fotografia')) {
                if ($actividad->fotografia && Storage::disk('public')->exists($actividad->fotografia)) {
                    Storage::disk('public')->delete($actividad->fotografia);
                }

                $file = $request->file('fotografia');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('actividades', $filename, 'public');
                $data['fotografia'] = $path;
            }

            $actividad->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Actividad actualizada exitosamente',
                'actividad' => $actividad->load(['categoria', 'usuario'])
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar la actividad'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $actividad = Actividad::findOrFail($id);

            if ($actividad->fotografia && Storage::disk('public')->exists($actividad->fotografia)) {
                Storage::disk('public')->delete($actividad->fotografia);
            }

            $actividad->delete();

            return response()->json([
                'success' => true,
                'message' => 'Actividad eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la actividad'], 500);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $actividad = Actividad::findOrFail($id);
            $actividad->status = $actividad->status == 1 ? 0 : 1;
            $actividad->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado exitosamente',
                'status' => $actividad->status
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al cambiar el estado'], 500);
        }
    }
}