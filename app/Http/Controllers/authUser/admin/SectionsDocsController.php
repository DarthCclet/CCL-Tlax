<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categorias;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class SectionsDocsController extends Controller
{
    public function index()
    {
        $pageTitle = 'Secciones';
        return view('AuthUser.pages.admin.sectionsList', compact( 'pageTitle'));
    }

    /**
     * Obtener todas las categorías con información adicional
     */
    public function getCategorias()
    {
        try {
            $categorias = Categorias::with(['parent', 'children', 'documentos'])
                ->orderBy('nivel')
                ->orderBy('orden')
                ->get()
                ->map(function ($categoria) {
                    return [
                        'id' => $categoria->id,
                        'nombre' => $categoria->nombre,
                        'slug' => $categoria->slug,
                        'descripcion' => $categoria->descripcion,
                        'parent_id' => $categoria->parent_id,
                        'nivel' => $categoria->nivel,
                        'orden' => $categoria->orden,
                        'status' => $categoria->status,
                        'parent_nombre' => $categoria->parent ? $categoria->parent->nombre : null,
                        'tipo' => $categoria->isRoot() ? 'Principal' : 'Subsección',
                        'ruta' => $this->getFullPath($categoria),
                        'total_documentos' => $categoria->documentos()->count(),
                        'total_subsecciones' => $categoria->children()->count(),
                        'created_at' => $categoria->created_at->format('d/m/Y'),
                        'updated_at' => $categoria->updated_at->format('d/m/Y'),
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $categorias
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las categorías: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener una categoría específica
     */
    public function show($id)
    {
        try {
            $categoria = Categorias::with(['parent', 'children', 'documentos'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $categoria->id,
                    'nombre' => $categoria->nombre,
                    'slug' => $categoria->slug,
                    'descripcion' => $categoria->descripcion,
                    'parent_id' => $categoria->parent_id,
                    'nivel' => $categoria->nivel,
                    'orden' => $categoria->orden,
                    'status' => $categoria->status,
                    'parent_nombre' => $categoria->parent ? $categoria->parent->nombre : null,
                    'tipo' => $categoria->isRoot() ? 'Principal' : 'Subsección',
                    'ruta' => $this->getFullPath($categoria),
                    'total_documentos' => $categoria->documentos()->count(),
                    'total_subsecciones' => $categoria->children()->count(),
                    'created_at' => $categoria->created_at->format('d/m/Y'),
                    'updated_at' => $categoria->updated_at->format('d/m/Y'),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Categoría no encontrada'
            ], 404);
        }
    }

    /**
     * Crear nueva categoría
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:100',
                'descripcion' => 'nullable|string',
                'parent_id' => 'nullable|exists:categorias,id',
                'status' => 'required|boolean'
            ]);

            DB::beginTransaction();

            // Calcular el nivel
            $nivel = 0;
            $parent = null;
            if ($request->parent_id) {
                $parent = Categorias::find($request->parent_id);
                $nivel = $parent->nivel + 1;
            }

            // Calcular el orden
            $orden = Categorias::where('parent_id', $request->parent_id)->max('orden') + 1;

            // Generar slug único
            $slug = Str::slug($request->nombre);
            $slugOriginal = $slug;
            $contador = 1;
            while (Categorias::where('slug', $slug)->exists()) {
                $slug = $slugOriginal . '-' . $contador;
                $contador++;
            }

            $categoria = Categorias::create([
                'nombre' => $request->nombre,
                'slug' => $slug,
                'descripcion' => $request->descripcion,
                'parent_id' => $request->parent_id,
                'nivel' => $nivel,
                'orden' => $orden,
                'status' => $request->status ? 1 : 0
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sección creada exitosamente',
                'data' => [
                    'id' => $categoria->id,
                    'nombre' => $categoria->nombre,
                    'slug' => $categoria->slug,
                    'descripcion' => $categoria->descripcion,
                    'parent_id' => $categoria->parent_id,
                    'nivel' => $categoria->nivel,
                    'orden' => $categoria->orden,
                    'status' => $categoria->status,
                    'parent_nombre' => $parent ? $parent->nombre : null,
                    'tipo' => $categoria->isRoot() ? 'Principal' : 'Subsección',
                    'ruta' => $this->getFullPath($categoria),
                    'total_documentos' => 0,
                    'total_subsecciones' => 0,
                    'created_at' => $categoria->created_at->format('d/m/Y'),
                    'updated_at' => $categoria->updated_at->format('d/m/Y'),
                ]
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la sección: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar categoría
     */
    public function update(Request $request, $id)
    {
        try {
            $categoria = Categorias::findOrFail($id);

            $request->validate([
                'nombre' => 'required|string|max:100',
                'descripcion' => 'nullable|string',
                'parent_id' => 'nullable|exists:categorias,id',
                'status' => 'required|boolean'
            ]);

            // Validar que no se asigne como padre a sí mismo o a sus descendientes
            if ($request->parent_id == $id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Una categoría no puede ser su propio padre'
                ], 422);
            }

            DB::beginTransaction();

            // Recalcular nivel si cambia el padre
            $nivel = $categoria->nivel;
            $parent = null;
            if ($request->parent_id != $categoria->parent_id) {
                if ($request->parent_id) {
                    $parent = Categorias::find($request->parent_id);
                    $nivel = $parent->nivel + 1;
                } else {
                    $nivel = 0;
                }
            } else if ($categoria->parent_id) {
                $parent = $categoria->parent;
            }

            // Actualizar slug si cambió el nombre
            $slug = $categoria->slug;
            if ($request->nombre != $categoria->nombre) {
                $slug = Str::slug($request->nombre);
                $slugOriginal = $slug;
                $contador = 1;
                while (Categorias::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                    $slug = $slugOriginal . '-' . $contador;
                    $contador++;
                }
            }

            $categoria->update([
                'nombre' => $request->nombre,
                'slug' => $slug,
                'descripcion' => $request->descripcion,
                'parent_id' => $request->parent_id,
                'nivel' => $nivel,
                'status' => $request->status ? 1 : 0
            ]);

            // Actualizar niveles de descendientes si cambió
            if ($request->parent_id != $categoria->parent_id) {
                $this->updateDescendantsLevel($categoria);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sección actualizada exitosamente',
                'data' => [
                    'id' => $categoria->id,
                    'nombre' => $categoria->nombre,
                    'slug' => $categoria->slug,
                    'descripcion' => $categoria->descripcion,
                    'parent_id' => $categoria->parent_id,
                    'nivel' => $categoria->nivel,
                    'orden' => $categoria->orden,
                    'status' => $categoria->status,
                    'parent_nombre' => $parent ? $parent->nombre : null,
                    'tipo' => $categoria->isRoot() ? 'Principal' : 'Subsección',
                    'ruta' => $this->getFullPath($categoria),
                    'total_documentos' => $categoria->documentos()->count(),
                    'total_subsecciones' => $categoria->children()->count(),
                    'created_at' => $categoria->created_at->format('d/m/Y'),
                    'updated_at' => $categoria->updated_at->format('d/m/Y'),
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la sección: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar categoría
     */
    public function destroy($id)
    {
        try {
            $categoria = Categorias::findOrFail($id);

            DB::beginTransaction();

            $categoria->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sección eliminada exitosamente'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la sección: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener categorías para select 
     */
    public function getCategoriasSelect()
    {
        try {
            $categorias = Categorias::where('status', 1)
                ->orderBy('nivel')
                ->orderBy('orden')
                ->get()
                ->map(function ($categoria) {
                    return [
                        'id' => $categoria->id,
                        'nombre' => $categoria->nombre,
                        'nivel' => $categoria->nivel,
                        'ruta' => $this->getFullPath($categoria, ' / ')
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $categorias
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las categorías'
            ], 500);
        }
    }

    /**
     * Obtener ruta completa
     */
    private function getFullPath($categoria, $separator = ' / ')
    {
        $path = collect([$categoria->nombre]);
        $parent = $categoria->parent;

        while ($parent) {
            $path->prepend($parent->nombre);
            $parent = $parent->parent;
        }

        return $path->implode($separator);
    }

    /**
     * Actualizar niveles de descendientes
     */
    private function updateDescendantsLevel($categoria)
    {
        foreach ($categoria->children as $child) {
            $child->update(['nivel' => $categoria->nivel + 1]);
            $this->updateDescendantsLevel($child);
        }
    }
}
