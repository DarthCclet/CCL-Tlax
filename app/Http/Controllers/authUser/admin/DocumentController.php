<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use App\Models\Documentos;
use App\Models\Categorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Str;

class DocumentController extends Controller
{
    /**
     * Listar todos los documentos con filtros
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $user = Auth::user();

            $query = Documentos::with(['categoria', 'user'])
                ->orderBy('created_at', 'desc');

            // Filtrar por categorías según permisos del usuario
            if (!$user->hasRole('administrador')) {
                $categoriasAccesibles = $user->role->categoriasVisibles->pluck('id')->toArray();
                $query->whereIn('categoria_id', $categoriasAccesibles);
            }

            // Filtros adicionales
            if ($request->has('categoria_id') && $request->categoria_id != '') {
                $query->where('categoria_id', $request->categoria_id);
            }

            if ($request->has('anio') && $request->anio != '') {
                $query->where('anio', $request->anio);
            }

            if ($request->has('status') && $request->status != '') {
                $query->where('status', $request->status);
            }

            $documentos = $query->get();

            return response()->json([
                'success' => true,
                'documentos' => $documentos->map(function ($doc) use ($user) {
                    return [
                        'id' => $doc->id,
                        'nombre' => $doc->nombre,
                        'descripcion' => $doc->descripcion,
                        'drive_link' => $doc->drive_link,
                        'archivo' => $doc->archivo,
                        'mime_type' => $doc->mime_type,
                        'tamanio' => $doc->getTamanioFormateado(),
                        'anio' => $doc->anio,
                        'trimestre' => $doc->trimestre,
                        'fecha' => $doc->fecha ? Carbon::parse($doc->fecha)->format('d/m/Y') : null,
                        'status' => $doc->status,
                        'categoria' => $doc->categoria ? $doc->categoria->nombre : 'Sin categoría',
                        'categoria_ruta' => $doc->getRutaCategoria(),
                        'usuario' => $doc->user ? $doc->user->name : 'Desconocido',
                        'created_at' => $doc->created_at->format('d/m/Y H:i'),
                        'updated_at' => $doc->updated_at->format('d/m/Y H:i'),
                        'permisos' => [
                            'puede_ver' => $user->puedeVerCategoria($doc->categoria_id),
                            'puede_editar' => $user->puedeEditarEnCategoria($doc->categoria_id),
                            'puede_eliminar' => $user->puedeEliminarEnCategoria($doc->categoria_id)
                        ]
                    ];
                })
            ]);
        }

        return view('AuthUser.pages.admin.documentList');
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('AuthUser.pages.admin.documentNew');
    }

    /**
     * Obtener categorías accesibles para el usuario
     */
    public function getCategorias()
    {
        $user = Auth::user();

        if ($user->hasRole('administrador')) {
            $categorias = Categorias::activas()
                ->whereNull('parent_id')
                ->with('childrenRecursive')
                ->orderBy('orden')
                ->get();
        } else {
            $categorias = $user->role->categoriasVisibles()
                ->whereNull('parent_id')
                ->with('childrenRecursive')
                ->orderBy('orden')
                ->get();
        }

        return response()->json([
            'success' => true,
            'categorias' => $this->buildCategoriaTree($categorias)
        ]);
    }

    /**
     * Crear árbol de categorías
     */
    private function buildCategoriaTree($categorias, $nivel = 0)
    {
        $tree = [];

        foreach ($categorias as $categoria) {
            $tree[] = [
                'id' => $categoria->id,
                'nombre' => str_repeat('—', $nivel) . ' ' . $categoria->nombre,
                'nivel' => $nivel
            ];

            if ($categoria->children && $categoria->children->count() > 0) {
                $tree = array_merge($tree, $this->buildCategoriaTree($categoria->children, $nivel + 1));
            }
        }

        return $tree;
    }

    /**
     * Guardar nuevo documento
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'archivo' => 'required|file|max:51200', // 50MB
            'anio' => 'required|integer|min:1900|max:2100',
            'categoria_id' => 'required|exists:categorias,id',
            'trimestre' => 'nullable|integer|min:1|max:4',
            'fecha' => 'nullable|date',
            'status' => 'required|in:0,1'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Verificar permisos
        if (!$user->puedeCrearEnCategoria($request->categoria_id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para crear documentos en esta categoría'
            ], 403);
        }

        try {
            $file = $request->file('archivo');
            $categoria = Categorias::findOrFail($request->categoria_id);

            // Construir la ruta jerárquica
            $carpetaDestino = $this->buildCarpetaJerarquica($categoria);
            $this->ensureDirectoryExists($carpetaDestino);

            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = Storage::disk('google')->putFileAs($carpetaDestino, $file, $fileName);
            Storage::disk('google')->setVisibility($filePath, 'public');
            $driveUrl = "https://drive.google.com/file/d/" . $filePath . "/view?usp=sharing";

            $documento = Documentos::create([
                'nombre' => $request->nombre,
                'descripcion' => $request->descripcion,
                'archivo' => $filePath,
                'drive_link' => $driveUrl, // <--- AQUÍ GUARDAS EL LINK DE GOOGLE
                'mime_type' => $file->getMimeType(),
                'tamanio' => $file->getSize(),
                'anio' => $request->anio,
                'trimestre' => $request->trimestre,
                'fecha' => $request->fecha,
                'status' => $request->status,
                'user_id' => $user->id,
                'categoria_id' => $request->categoria_id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Documento creado exitosamente',
                'documento' => $documento,
                'carpeta_drive' => $carpetaDestino
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al subir el archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Importante que se asegure que el directorio existe en Google Drive
     * Crea toda la jerarquía de carpetas si no existe
     * 
     * @param string $path Ruta completa del directorio
     * @return void
     */
    private function ensureDirectoryExists($path)
    {
        $disk = Storage::disk('google');

        // Si el directorio ya existe, no hacer nada
        if ($disk->exists($path)) {
            return;
        }

        // Dividir la ruta en partes
        $parts = explode('/', $path);
        $currentPath = '';

        // Crear cada nivel de la jerarquía
        foreach ($parts as $part) {
            $currentPath .= ($currentPath ? '/' : '') . $part;

            if (!$disk->exists($currentPath)) {
                $disk->makeDirectory($currentPath);
            }
        }
    }

    /**
     * Construir la ruta jerárquica de carpetas basada en la categoría
     * 
     * @param Categorias $categoria
     * @return string Ruta completa de carpetas
     */
    private function buildCarpetaJerarquica($categoria)
    {
        $rutaCategorias = [];

        // Obtener todos los ancestros (padres) de la categoría
        $ancestros = $categoria->ancestors();

        // Agregar los ancestros en orden
        foreach ($ancestros as $ancestro) {
            $rutaCategorias[] = Str::slug($ancestro->nombre);
        }

        // Agregar la categoría actual
        $rutaCategorias[] = Str::slug($categoria->nombre);

        // Construir la ruta completa: documentos/etc//padre/hijo/nieto
        return 'documentos/' . implode('/', $rutaCategorias);
    }

    /**
     * Mostrar detalles de un documento
     */
    public function show($id)
    {
        $documento = Documentos::with(['categoria', 'user'])->findOrFail($id);
        $user = Auth::user();

        // Verificar permisos
        if (!$user->puedeVerCategoria($documento->categoria_id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ver este documento'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'documento' => [
                'id' => $documento->id,
                'nombre' => $documento->nombre,
                'descripcion' => $documento->descripcion,
                'archivo' => $documento->archivo,
                'mime_type' => $documento->mime_type,
                'tamanio' => $documento->getTamanioFormateado(),
                'anio' => $documento->anio,
                'trimestre' => $documento->trimestre,
                'fecha' => $documento->fecha ? Carbon::parse($documento->fecha)->format('d/m/Y') : null,
                'status' => $documento->status,
                'categoria' => $documento->categoria ? $documento->categoria->nombre : 'Sin categoría',
                'categoria_id' => $documento->categoria_id,
                'usuario' => $documento->user ? $documento->user->name : 'Desconocido',
                'created_at' => $documento->created_at->format('d/m/Y H:i'),
                'updated_at' => $documento->updated_at->format('d/m/Y H:i'),
            ]
        ]);
    }

    /**
     * Actualizar documento
     */
    public function update(Request $request, $id)
    {
        $documento = Documentos::findOrFail($id);
        $user = Auth::user();

        if (!$user->puedeEditarEnCategoria($documento->categoria_id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para editar este documento'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'archivo' => 'nullable|file|max:51200',
            'anio' => 'required|integer|min:1900|max:2100',
            'categoria_id' => 'required|exists:categorias,id',
            'trimestre' => 'nullable|integer|min:1|max:4',
            'fecha' => 'nullable|date',
            'status' => 'required|in:0,1',
            'drive_link' => 'nullable|string' 
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = $request->only(['nombre', 'descripcion', 'anio', 'trimestre', 'fecha', 'status', 'categoria_id', 'drive_link']);

            // Si hay nuevo archivo
            if ($request->hasFile('archivo')) {
                $file = $request->file('archivo');
                $categoria = Categorias::findOrFail($request->categoria_id);

                // Construir nueva ruta jerárquica
                $carpetaDestino = $this->buildCarpetaJerarquica($categoria);

                $this->ensureDirectoryExists($carpetaDestino);
                
                if ($documento->archivo) {
                    Storage::disk('google')->delete($documento->archivo);
                }

                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = Storage::disk('google')->putFileAs($carpetaDestino, $file, $fileName);

                Storage::disk('google')->setVisibility($filePath, 'public');
                $driveUrl = "https://drive.google.com/file/d/" . $filePath . "/view?usp=sharing";

                $data['archivo'] = $filePath;
                $data['mime_type'] = $file->getMimeType();
                $data['tamanio'] = $file->getSize();
                $data['drive_link'] = $driveUrl;
            } else {
                if ($request->categoria_id != $documento->categoria_id && $documento->archivo) {
                    $categoria = Categorias::findOrFail($request->categoria_id);
                    $carpetaDestino = $this->buildCarpetaJerarquica($categoria);

                    $this->ensureDirectoryExists($carpetaDestino);
                    $nombreArchivo = basename($documento->archivo);

                    $contenido = Storage::disk('google')->get($documento->archivo);
                    $nuevaRuta = $carpetaDestino . '/' . $nombreArchivo;
                    
                    Storage::disk('google')->put($nuevaRuta, $contenido);
                    Storage::disk('google')->delete($documento->archivo);

                    $data['archivo'] = $nuevaRuta;
                }
            }

            $documento->update($data);

            return response()->json([
                'success' => true,
                'message' => 'Documento actualizado exitosamente',
                'documento' => $documento
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar documento
     */
    public function destroy($id)
    {
        $documento = Documentos::findOrFail($id);
        $user = Auth::user();

        // Verificar permisos
        if (!$user->puedeEliminarEnCategoria($documento->categoria_id)) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para eliminar este documento'
            ], 403);
        }

        try {
            // Eliminar archivo de Google Drive
            if ($documento->archivo) {
                Storage::disk('google')->delete($documento->archivo);
            }

            $documento->delete();

            return response()->json([
                'success' => true,
                'message' => 'Documento eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Descargar documento
     */
    public function download($id)
    {
        $documento = Documentos::findOrFail($id);
        $user = Auth::user();

        if (!$user->puedeVerCategoria($documento->categoria_id)) {
            abort(403, 'No tienes permisos para descargar este documento');
        }

        try {
            $contenido = Storage::disk('google')->get($documento->archivo);

            return response($contenido, 200, [
                'Content-Type' => $documento->mime_type,
                'Content-Disposition' => 'attachment; filename="' . $documento->nombre . '"',
            ]);

        } catch (\Exception $e) {
            abort(404, 'Archivo no encontrado');
        }
    }
}