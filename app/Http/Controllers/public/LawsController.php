<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Models\Categorias;
use App\Models\Documentos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LawsController extends Controller
{
    /**
     * Mostrar la página de legales con las categorías raíz
     */
    // En App\Http... \LawsController.php

public function index()
{
    $categoriasRaiz = Categorias::roots()
        ->with([
            'documentosActivos',
            'childrenRecursive.documentosActivos' 
        ])
        ->get();

    $categoriasProcesadas = $categoriasRaiz->map(function ($categoria) {
        // Obtener documentos de la raíz
        $documentosRaiz = $categoria->documentosActivos;

        //  Obtener TODOS los documentos de TODAS las subcarpetas
        $documentosDescendientes = collect();

        if ($categoria->childrenRecursive) {
            foreach ($categoria->childrenRecursive as $descendiente) {
                // 'documentosActivos' de cada descendiente también está cargado
                $documentosDescendientes = $documentosDescendientes->merge($descendiente->documentosActivos);
            }
        }

        // Combinarlos todos y obtener los años únicos
        $todosLosDocumentos = $documentosRaiz->merge($documentosDescendientes);

        //Logica para obtener los años
        $anios = $todosLosDocumentos
                    ->pluck('anio')
                    ->filter()
                    ->unique()
                    ->sortDesc()
                    ->values();
        // Formatear los documentos de la raíz (tu código existente)
        $documentosRaizFormateados = $documentosRaiz->map(function ($doc) {
            return $this->formatearDocumento($doc);
        });

        // Devolver el array completo
        return [
            'id' => $categoria->id,
            'nombre' => $categoria->nombre,
            'slug' => $categoria->slug,
            'descripcion' => $categoria->descripcion,
            'icono' => $this->getIconoCategoria($categoria->nombre),
            'arbol' => $this->construirArbolCompleto($categoria),
            'documentos' => $documentosRaizFormateados,

            'anios_disponibles' => $anios // <-- ¡AQUÍ ESTÁ LA NUEVA VARIABLE!
        ];
    });

    return view('Client.pages.legal', compact('categoriasProcesadas'));
}

    /**
     * Construir árbol completo de categorías y documentos recursivamente
     */
    private function construirArbolCompleto($categoria)
    {
        $arbol = [];

        // Si tiene hijos, procesarlos recursivamente
        if ($categoria->hasChildren()) {
            foreach ($categoria->children as $hijo) {
                $nodoHijo = [
                    'id' => $hijo->id,
                    'nombre' => $hijo->nombre,
                    'slug' => $hijo->slug,
                    'descripcion' => $hijo->descripcion,
                    'icono' => $this->getIconoCategoria($hijo->nombre),
                    'nivel' => $hijo->nivel,
                    'tiene_hijos' => $hijo->hasChildren(),
                    'tiene_documentos' => $hijo->hasDocumentos(),
                    'documentos' => [],
                    'hijos' => []
                ];

                // Agregar documentos de este hijo
                if ($hijo->hasDocumentos()) {
                    $nodoHijo['documentos'] = $hijo->documentosActivos->map(function ($doc) {
                        return $this->formatearDocumento($doc);
                    })->toArray();
                }

                // Procesar hijos recursivamente
                if ($hijo->hasChildren()) {
                    $nodoHijo['hijos'] = $this->construirArbolCompleto($hijo);
                }

                $arbol[] = $nodoHijo;
            }
        }

        return $arbol;
    }

    /**
     * Formatear documento para el frontend
     */
    private function formatearDocumento($documento)
    {
        return [
            'id' => $documento->id,
            'nombre' => $documento->nombre,
            'descripcion' => $documento->descripcion,
            'tamanio' => $documento->getTamanioFormateado(),
            'mime_type' => $documento->mime_type,
            'anio' => $documento->anio,
            'trimestre' => $documento->trimestre,
            'fecha' => $documento->fecha ? $documento->fecha->format('d/m/Y') : null,
            'version' => $documento->version,
            'archivo' => $documento->archivo
        ];
    }

    /**
     * Obtener información de un documento específico para el modal
     */
    public function getDocumento($documentoId)
    {
        try {
            $documento = Documentos::activos()
                ->with(['categoria'])
                ->findOrFail($documentoId);

            $filename = $documento->archivo;
            $disk = Storage::disk('google');
            $previewUrl = null;
            $downloadUrl = null;

            // Verificamos si existe. Si falla, es probable por el caché .
            if ($disk->exists($filename)) {

                // ¡Estas rutas funcionarán ahora!
                $previewUrl = route('drive.view', ['filename' => $filename]);
                $downloadUrl = route('drive.download', ['filename' => $filename]);

            } else {
                 \Log::warning("Archivo no encontrado en Google Drive (getDocumento): $filename");
            }

            // 4. Devuelve el JSON
            return response()->json([
                'success' => true,
                'documento' => [
                    'id' => $documento->id,
                    'nombre' => $documento->nombre,
                    'descripcion' => $documento->descripcion,

                    'archivo' => [
                        'preview' => $previewUrl, // URL temporal para el iframe
                        'download' => $downloadUrl, // URL segura de tu app
                        'original_filename' => $documento->archivo
                    ],

                    'mime_type' => $documento->mime_type,
                    'tamanio' => $documento->getTamanioFormateado(),
                    'anio' => $documento->anio,
                    'trimestre' => $documento->trimestre,
                    'fecha' => $documento->fecha ? $documento->fecha->format('d/m/Y') : null,
                    'version' => $documento->version,
                    'categoria' => [
                        'nombre' => $documento->categoria->nombre,
                        'ruta' => $documento->getRutaCategoria()
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Documento no encontrado o error: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Procesar URL de Google Drive para preview y descarga
     */
    private function procesarUrlDrive($url)
    {
        // Si ya es una URL de Google Drive, extraer ID
        if (strpos($url, 'drive.google.com') !== false) {
            preg_match('/\/d\/([a-zA-Z0-9_-]+)/', $url, $matches);

            if (isset($matches[1])) {
                $fileId = $matches[1];
                return [
                    'preview' => "https://drive.google.com/file/d/{$fileId}/preview",
                    'download' => "https://drive.google.com/uc?export=download&id={$fileId}",
                    'original' => $url
                ];
            }
        }

        // Si es solo un ID de archivo
        if (preg_match('/^[a-zA-Z0-9_-]+$/', $url)) {
            return [
                'preview' => "https://drive.google.com/file/d/{$url}/preview",
                'download' => "https://drive.google.com/uc?export=download&id={$url}",
                'original' => "https://drive.google.com/file/d/{$url}/view"
            ];
        }

        // Si no coincide con ningún formato, devolver tal cual
        return [
            'preview' => $url,
            'download' => $url,
            'original' => $url
        ];
    }

    /**
     * Determinar icono según el tipo de categoría
     */
    private function getIconoCategoria($nombre)
    {
        $nombre = strtolower($nombre);

        if (strpos($nombre, 'transparencia') !== false)
            return 'bi-eye';
        if (strpos($nombre, 'contabilidad') !== false)
            return 'bi-calculator';
        if (strpos($nombre, 'comunicación') !== false || strpos($nombre, 'comunicado') !== false)
            return 'bi-megaphone';
        if (strpos($nombre, 'normativa') !== false || strpos($nombre, 'legal') !== false || strpos($nombre, 'reglamento') !== false)
            return 'bi-book';
        if (strpos($nombre, 'obligación') !== false)
            return 'bi-file-earmark-text';
        if (strpos($nombre, 'financiero') !== false || strpos($nombre, 'estados') !== false)
            return 'bi-graph-up';
        if (strpos($nombre, 'marco') !== false || strpos($nombre, 'jurídico') !== false)
            return 'bi-journal-text';
        if (strpos($nombre, 'facultad') !== false)
            return 'bi-shield-check';

        return 'bi-folder2-open';
    }

    //Tiene error en LOG, response y download. Pero es normal por la extenciones VScode y Windows
    public function view($filename){
        try {
            $disk = Storage::disk('google');

            // ¡¡HEMOS QUITADO clearCache()!!

            if (!$disk->exists($filename)) {
                // Si falla aquí, es casi seguro por el caché del paquete
                \Log::error("Error en VIEW: El archivo '$filename' no se encontró (posible caché obsoleto).");
                abort(404, 'Archivo no encontrado. Intente recargar en unos minutos.');
            }

            // Esta línea es correcta y debería funcionar
            return $disk->response($filename);

        } catch (\Exception $e) {
            \Log::error("Error en VIEW: " . $e->getMessage());
            abort(500, 'No se pudo mostrar el archivo.');
        }
    }

    /**
     * READ (Leer) - Descargar un archivo
     *
     */
    public function download($filename){
        try {
            $disk = Storage::disk('google');

            // ¡¡HEMOS QUITADO clearCache()!!

            if (!$disk->exists($filename)) {
                // Si falla aquí, es casi seguro por el caché del paquete
                \Log::error("Error en DOWNLOAD: El archivo '$filename' no se encontró (posible caché obsoleto).");
                abort(404, 'Archivo no encontrado. Intente recargar en unos minutos.');
            }

            // Esta línea es correcta y debería funcionar
            return $disk->download($filename);

        } catch (\Exception $e) {
            \Log::error("Error en DOWNLOAD: " . $e->getMessage());
            abort(500, 'No se pudo descargar el archivo.');
        }

    }
}

