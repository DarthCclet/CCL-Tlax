<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Categorias;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RoleListController extends Controller
{
    public function index()
    {
        return view('AuthUser.pages.admin.roleList');
    }

    // Obtener todos los roles
    public function getRoles()
    {
        try {
            $roles = Role::withCount('users')
                ->with(['categorias' => function($query) {
                    $query->select('categorias.id', 'categorias.nombre');
                }])
                ->get()
                ->map(function($role) {
                    return [
                        'id' => $role->id,
                        'nombre' => $role->nombre,
                        'created_at' => $role->created_at->format('d/m/Y H:i'),
                        'updated_at' => $role->updated_at->format('d/m/Y H:i'),
                        'users_count' => $role->users_count,
                        'categorias_count' => $role->categorias->count()
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $roles
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los roles: ' . $e->getMessage()
            ], 500);
        }
    }

    // Mostrar un rol específico con sus permisos
    public function show($id)
    {
        try {
            $role = Role::with(['categorias' => function($query) {
                $query->where('categorias.status', 1)
                      ->orderBy('categorias.nombre');
            }])->findOrFail($id);

            $categorias = Categorias::where('status', 1)
                ->orderBy('nombre')
                ->get();

            $permisos = [];
            foreach ($categorias as $categoria) {
                $relacion = $role->categorias->firstWhere('id', $categoria->id);
                
                $permisos[] = [
                    'categoria_id' => $categoria->id,
                    'categoria_nombre' => $categoria->nombre,
                    'puede_ver' => $relacion ? (bool)$relacion->pivot->puede_ver : false,
                    'puede_crear' => $relacion ? (bool)$relacion->pivot->puede_crear : false,
                    'puede_editar' => $relacion ? (bool)$relacion->pivot->puede_editar : false,
                    'puede_eliminar' => $relacion ? (bool)$relacion->pivot->puede_eliminar : false,
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $role->id,
                    'nombre' => $role->nombre,
                    'created_at' => $role->created_at->format('d/m/Y H:i'),
                    'updated_at' => $role->updated_at->format('d/m/Y H:i'),
                    'permisos' => $permisos
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener el rol: ' . $e->getMessage()
            ], 500);
        }
    }

    // Actualizar permisos del rol (sin cambiar nombre)
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'permisos' => 'nullable|array',
            'permisos.*.categoria_id' => 'required|exists:categorias,id',
            'permisos.*.puede_ver' => 'boolean',
            'permisos.*.puede_crear' => 'boolean',
            'permisos.*.puede_editar' => 'boolean',
            'permisos.*.puede_eliminar' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        DB::beginTransaction();
        try {
            $role = Role::findOrFail($id);

            // Sincronizar permisos
            $role->categorias()->detach();

            if ($request->has('permisos') && is_array($request->permisos)) {
                foreach ($request->permisos as $permiso) {
                    if (isset($permiso['puede_ver']) && $permiso['puede_ver']) {
                        $role->categorias()->attach($permiso['categoria_id'], [
                            'puede_ver' => $permiso['puede_ver'] ?? false,
                            'puede_crear' => $permiso['puede_crear'] ?? false,
                            'puede_editar' => $permiso['puede_editar'] ?? false,
                            'puede_eliminar' => $permiso['puede_eliminar'] ?? false,
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permisos actualizados exitosamente',
                'data' => $role
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar los permisos: ' . $e->getMessage()
            ], 500);
        }
    }

    // Obtener categorías disponibles
    public function getCategorias()
    {
        try {
            $categorias = Categorias::where('status', 1)
                ->orderBy('nombre')
                ->get(['id', 'nombre']);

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
}