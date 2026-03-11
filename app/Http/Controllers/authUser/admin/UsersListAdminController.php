<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UsersListAdminController extends Controller
{
    public function index()
    {
        $pageTitle = 'Usuarios';
        $roles = Role::all();
        return view('AuthUser.pages.admin.userList', compact('pageTitle', 'roles'));
    }

    /**
     * usuarios con filtros y búsqueda
     */
    public function getUsers(Request $request)
    {
        try {
            $query = User::with('role');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nick', 'like', "%{$search}%");
                });
            }

            if ($request->filled('role_id')) {
                $query->where('role_id', $request->role_id);
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('date_filter')) {
                switch ($request->date_filter) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'month':
                        $query->whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year);
                        break;
                    case 'year':
                        $query->whereYear('created_at', now()->year);
                        break;
                }
            }

            $query->orderBy('created_at', 'desc');
            $users = $query->get()->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nick' => $user->nick,
                    'imagen' => $user->imagen ? Storage::url($user->imagen) : asset('resources/admin/images/user/default-avatar.jpg'),
                    'status' => $user->status,
                    'role_id' => $user->role_id,
                    'role_name' => $user->role ? $user->role->nombre : 'Sin rol',
                    'documentos_count' => $user->documentos()->count(),
                    'created_at' => $user->created_at->format('d/m/Y H:i'),
                    'updated_at' => $user->updated_at->diffForHumans(),
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $users
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuarios: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener un usuario específico
     */
    public function show($id)
    {
        try {
            $user = User::with('role')->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'nick' => $user->nick,
                    'imagen' => $user->imagen ? Storage::url($user->imagen) : asset('resources/admin/images/user/default-avatar.jpg'),
                    'status' => $user->status,
                    'role_id' => $user->role_id,
                    'role_name' => $user->role ? $user->role->nombre : 'Sin rol',
                    'documentos_count' => $user->documentos()->count(),
                    'created_at' => $user->created_at->format('d/m/Y H:i:s'),
                    'updated_at' => $user->updated_at->format('d/m/Y H:i:s'),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }
    }

    /**
     * Crear un nuevo usuario
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'nick' => 'required|string|max:50|unique:users,nick',
                'password' => 'required|string|min:8|confirmed',
                'role_id' => 'required|exists:roles,id',
                'status' => 'required|in:0,1',
                'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ], [
                'name.required' => 'El nombre es obligatorio',
                'email.required' => 'El correo electrónico es obligatorio',
                'email.email' => 'El correo electrónico debe ser válido',
                'email.unique' => 'El correo electrónico ya está registrado',
                'nick.required' => 'El nombre de usuario es obligatorio',
                'nick.unique' => 'El nombre de usuario ya está en uso',
                'password.required' => 'La contraseña es obligatoria',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres',
                'password.confirmed' => 'Las contraseñas no coinciden',
                'role_id.required' => 'El rol es obligatorio',
                'role_id.exists' => 'El rol seleccionado no existe',
                'imagen.image' => 'El archivo debe ser una imagen',
                'imagen.max' => 'La imagen no debe pesar más de 2MB'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $request->except('imagen', 'password_confirmation');
            $data['password'] = Hash::make($request->password);

            if ($request->hasFile('imagen')) {
                $imagen = $request->file('imagen');
                $nombreArchivo = Str::random(40) . '.' . $imagen->getClientOriginalExtension();

                $directorio = 'public/usuarios';
                if (!Storage::exists($directorio)) {
                    Storage::makeDirectory($directorio);
                }

                $path = $imagen->storeAs($directorio, $nombreArchivo);
                $data['imagen'] = str_replace('public/', '', $path);
            }

            $user = User::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'data' => $user
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar un usuario existente
     */
    public function update(Request $request, $id)
    {
        try {
            $user = User::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'nick' => 'required|string|max:50|unique:users,nick,' . $id,
                'password' => 'nullable|string|min:8|confirmed',
                'role_id' => 'required|exists:roles,id',
                'status' => 'required|in:0,1',
                'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ], [
                'name.required' => 'El nombre es obligatorio',
                'email.required' => 'El correo electrónico es obligatorio',
                'email.email' => 'El correo electrónico debe ser válido',
                'email.unique' => 'El correo electrónico ya está registrado',
                'nick.required' => 'El nombre de usuario es obligatorio',
                'nick.unique' => 'El nombre de usuario ya está en uso',
                'password.min' => 'La contraseña debe tener al menos 8 caracteres',
                'password.confirmed' => 'Las contraseñas no coinciden',
                'role_id.required' => 'El rol es obligatorio',
                'role_id.exists' => 'El rol seleccionado no existe',
                'imagen.image' => 'El archivo debe ser una imagen',
                'imagen.max' => 'La imagen no debe pesar más de 2MB'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $data = $request->except('imagen', 'password', 'password_confirmation');

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            if ($request->hasFile('imagen')) {
                // Eliminar imagen anterior si existe
                if ($user->imagen && Storage::exists('public/' . $user->imagen)) {
                    Storage::delete('public/' . $user->imagen);
                }

                $imagen = $request->file('imagen');
                $nombreArchivo = Str::random(40) . '.' . $imagen->getClientOriginalExtension();

                $directorio = 'public/usuarios';
                if (!Storage::exists($directorio)) {
                    Storage::makeDirectory($directorio);
                }

                $path = $imagen->storeAs($directorio, $nombreArchivo);
                $data['imagen'] = str_replace('public/', '', $path);
            }

            $user->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente',
                'data' => $user
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar un usuario
     */
    public function destroy($id)
    {
        try {
            $user = User::findOrFail($id);

            if ($user->imagen && Storage::exists('public/' . $user->imagen)) {
                Storage::delete('public/' . $user->imagen);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cambiar estado del usuario
     */
    public function toggleStatus($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->status = $user->status == 1 ? 0 : 1;
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado exitosamente',
                'status' => $user->status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar estado: ' . $e->getMessage()
            ], 500);
        }
    }
}