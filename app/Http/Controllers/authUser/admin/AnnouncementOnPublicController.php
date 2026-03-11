<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AnnouncementOnPublicController extends Controller
{
    private $announcementsPath = 'announcements/events.json';
    private $announcementsDir = 'announcements';

    private function ensureStorageExists()
    {
        try {
            if (!Storage::exists($this->announcementsDir)) {
                Storage::makeDirectory($this->announcementsDir);
            }

            if (!Storage::exists($this->announcementsPath)) {
                Storage::put($this->announcementsPath, json_encode([], JSON_PRETTY_PRINT));
            }

            return true;
        } catch (\Exception $e) {
            \Log::error('Error al crear estructura de almacenamiento de anuncios: ' . $e->getMessage());
            return false;
        }
    }

    public function index()
    {
        $this->ensureStorageExists();
        return view('AuthUser.pages.admin.announcementsOnPublic');
    }

    public function getEvents()
    {
        try {
            $this->ensureStorageExists();

            $events = $this->loadEvents();
            return response()->json($events);
        } catch (\Exception $e) {
            \Log::error('Error al cargar eventos: ' . $e->getMessage());
            return response()->json(['error' => 'Error al cargar eventos'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            if (!$this->ensureStorageExists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al inicializar el sistema de almacenamiento'
                ], 500);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'area' => 'required|string|max:255',
                'start' => 'required|date',
                'end' => 'nullable|date|after_or_equal:start',
                'description' => 'nullable|string',
                'type' => 'required|string'
            ]);

            $events = $this->loadEvents();

            $newEvent = [
                'id' => uniqid('event_'),
                'title' => $validated['title'],
                'area' => $validated['area'],
                'start' => $validated['start'],
                'end' => $validated['end'] ?? $validated['start'],
                'allDay' => true,
                'description' => $validated['description'] ?? '',
                'className' => $validated['type'],
                'created_at' => now()->toIso8601String()
            ];

            $events[] = $newEvent;

            if (!Storage::put($this->announcementsPath, json_encode($events, JSON_PRETTY_PRINT))) {
                throw new \Exception('No se pudo escribir en el archivo de almacenamiento');
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento creado exitosamente',
                'event' => $newEvent
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error al crear evento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear el evento: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (!$this->ensureStorageExists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al inicializar el sistema de almacenamiento'
                ], 500);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'area' => 'required|string|max:255',
                'start' => 'required|date',
                'end' => 'nullable|date|after_or_equal:start',
                'description' => 'nullable|string',
                'type' => 'required|string'
            ]);

            $events = $this->loadEvents();
            $found = false;

            foreach ($events as &$event) {
                if ($event['id'] === $id) {
                    $event['title'] = $validated['title'];
                    $event['area'] = $validated['area'];
                    $event['start'] = $validated['start'];
                    $event['end'] = $validated['end'] ?? $validated['start'];
                    $event['description'] = $validated['description'] ?? '';
                    $event['className'] = $validated['type'];
                    $event['updated_at'] = now()->toIso8601String();
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evento no encontrado'
                ], 404);
            }

            if (!Storage::put($this->announcementsPath, json_encode($events, JSON_PRETTY_PRINT))) {
                throw new \Exception('No se pudo escribir en el archivo de almacenamiento');
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento actualizado exitosamente'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error al actualizar evento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el evento: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            if (!$this->ensureStorageExists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al inicializar el sistema de almacenamiento'
                ], 500);
            }

            $events = $this->loadEvents();
            $initialCount = count($events);

            $filtered = array_filter($events, function ($event) use ($id) {
                return $event['id'] !== $id;
            });

            if (count($filtered) === $initialCount) {
                return response()->json([
                    'success' => false,
                    'message' => 'Evento no encontrado'
                ], 404);
            }

            if (!Storage::put($this->announcementsPath, json_encode(array_values($filtered), JSON_PRETTY_PRINT))) {
                throw new \Exception('No se pudo escribir en el archivo de almacenamiento');
            }

            return response()->json([
                'success' => true,
                'message' => 'Evento eliminado exitosamente'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error al eliminar evento: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el evento: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getActiveAnnouncements()
    {
        try {
            $this->ensureStorageExists();

            $events = $this->loadEvents();
            $now = Carbon::now();

            $activeEvents = array_filter($events, function ($event) use ($now) {
                $startDate = Carbon::parse($event['start']);
                $endDate = Carbon::parse($event['end']);

                $threeDaysBefore = $startDate->copy()->subDays(3);
                return $now->greaterThanOrEqualTo($threeDaysBefore) && $now->lessThanOrEqualTo($endDate->endOfDay());
            });

            return response()->json(array_values($activeEvents));
        } catch (\Exception $e) {
            \Log::error('Error al cargar anuncios activos: ' . $e->getMessage());
            return response()->json([], 200); // Retornar array vacío en caso de error para no romper el frontend
        }
    }

    private function loadEvents()
    {
        try {
            $this->ensureStorageExists();

            $content = Storage::get($this->announcementsPath);
            $events = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                \Log::warning('Error al decodificar JSON de eventos, reiniciando archivo: ' . json_last_error_msg());
                Storage::put($this->announcementsPath, json_encode([], JSON_PRETTY_PRINT));
                return [];
            }

            return $events ?? [];
        } catch (\Exception $e) {
            \Log::error('Error al cargar eventos desde archivo: ' . $e->getMessage());
            return [];
        }
    }
}