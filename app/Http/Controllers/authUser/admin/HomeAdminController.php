<?php

namespace App\Http\Controllers\authUser\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Categorias;
use App\Models\Documentos;
use App\Models\Role;
use App\Models\Actividad;
use Illuminate\Http\Request;

class HomeAdminController extends Controller
{
    public function index()
    {
        $pageTitle = 'Panel';
        $stats = [
            'usuarios_totales' => User::count(),
            'usuarios_activos' => User::where('status', 1)->count(),
            'secciones_totales' => Categorias::count(),
            'secciones_activas' => Categorias::where('status', 1)->count(),
            'documentos_totales' => Documentos::count(),
            'documentos_activos' => Documentos::where('status', 1)->count(),
            'roles_totales' => Role::count(),
        ];

        $ultimasActividades = Actividad::with(['categoria', 'usuario'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $ultimosDocumentos = Documentos::with(['categoria', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('AuthUser.pages.admin.index', compact('pageTitle','stats', 'ultimasActividades', 'ultimosDocumentos'));
    }
}