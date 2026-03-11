<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use App\Models\CategoriaActividad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriesActivitiesController extends Controller
{
    // Obtener todas las categorías
    public function getCategorias()
    {
        try {
            $categorias = CategoriaActividad::withCount('actividades')
                ->orderBy('nombre')
                ->get();

            return response()->json($categorias);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener categorías'], 500);
        }
    }

    public function getCategoriasSelect()
    {
        try {
            $categorias = CategoriaActividad::where('status', 1)
                ->select('id', 'nombre', 'color')
                ->orderBy('nombre')
                ->get();

            return response()->json($categorias);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener categorías'], 500);
        }
    }

    public function show($id)
    {
        try {
            $categoria = CategoriaActividad::findOrFail($id);
            return response()->json($categoria);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Categoría no encontrada'], 404);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'color.regex' => 'El color debe ser un código hexadecimal válido',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $categoria = CategoriaActividad::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente',
                'categoria' => $categoria
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear la categoría'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string',
            'color' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'nombre.required' => 'El nombre es obligatorio',
            'color.regex' => 'El color debe ser un código hexadecimal válido',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $categoria = CategoriaActividad::findOrFail($id);
            $categoria->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Categoría actualizada exitosamente',
                'categoria' => $categoria
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar la categoría'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $categoria = CategoriaActividad::findOrFail($id);

            if ($categoria->actividades()->count() > 0) {
                return response()->json([
                    'error' => 'No se puede eliminar la categoría porque tiene actividades asociadas'
                ], 400);
            }

            $categoria->delete();

            return response()->json([
                'success' => true,
                'message' => 'Categoría eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la categoría'], 500);
        }
    }
}