<?php

namespace App\Http\Controllers\pulic;

use App\Helpers\VideoHelper;
use App\Http\Controllers\Controller;
use App\Models\Actividad;
use App\Models\CategoriaActividad;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicActivitiesController extends Controller
{
    public function index()
    {
        $actividades = Actividad::with(['categoria', 'usuario'])
            ->activas()
            ->orderByDesc('fecha_evento')
            ->paginate(12);

        $actividadesData = $actividades->map(function ($act) {
            return [
                'id' => $act->id,
                'titulo' => $act->titulo,
                'descripcion' => $act->descripcion,
                'ubicacion' => $act->ubicacion,
                'fecha_evento' => $act->fecha_evento instanceof Carbon
                    ? $act->fecha_evento->format('d M Y')
                    : Carbon::parse($act->fecha_evento)->format('d M Y'),
                'fecha_evento_completa' => $act->fecha_evento instanceof Carbon
                    ? $act->fecha_evento->format('l, d \d\e F \d\e Y')
                    : Carbon::parse($act->fecha_evento)->format('l, d \d\e F \d\e Y'),
                'fotografia_url' => $act->fotografia_url,
                'video_url' => $act->video_url,
                'video_embed' => VideoHelper::getEmbedUrl($act->video_url),
                'categoria' => [
                    'nombre' => $act->categoria->nombre ?? 'General',
                    'color' => $act->categoria->color ?? '#096b35ff',
                ],
                'usuario' => [
                    'nombre' => $act->usuario->name ?? 'CCLETLAX',
                ],
            ];
        });

        $categorias = CategoriaActividad::activas()
            ->withCount('actividades')
            ->whereHas('actividades', function ($query) {
                $query->where('status', 1);
            })
            ->orderBy('nombre')
            ->get();

        return view('Client.pages.activities', compact('actividades', 'categorias', 'actividadesData'));
    }

    public function loadMore(Request $request)
    {
        $page = $request->get('page', 1);
        $categoria = $request->get('categoria');

        $query = Actividad::with(['categoria', 'usuario'])
            ->activas()
            ->orderByDesc('fecha_evento');

        if ($categoria && $categoria !== 'all') {
            $query->whereHas('categoria', function ($q) use ($categoria) {
                $q->where('nombre', $categoria);
            });
        }

        $actividades = $query->paginate(12, ['*'], 'page', $page);

        return response()->json([
            'html' => view('Client.partials.activity-cards', compact('actividades'))->render(),
            'hasMore' => $actividades->hasMorePages()
        ]);
    }
}