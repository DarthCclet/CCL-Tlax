@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">
@endpush

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            @include('AuthUser.components.breadcrumb', [
                'title' => 'Tablero',
                'breadcrumbs' => [
                    ['title' => 'Inicio', 'route' => 'admin-index'],
                    ['title' => 'Tablero', 'active' => true]
                ]
            ])
            
            <div class="row">
                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-2 f-w-400 text-muted">Usuarios registrados</h6>
                                    <h4 class="mb-0">{{ number_format($stats['usuarios_totales']) }}</h4>
                                    <small class="text-success">{{ $stats['usuarios_activos'] }} activos</small>
                                </div>
                                <div class="avtar avtar-lg bg-light-primary">
                                    <i class="ti ti-users f-24"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-2 f-w-400 text-muted">Secciones totales</h6>
                                    <h4 class="mb-0">{{ number_format($stats['secciones_totales']) }}</h4>
                                    <small class="text-success">{{ $stats['secciones_activas'] }} activas</small>
                                </div>
                                <div class="avtar avtar-lg bg-light-success">
                                    <i class="ti ti-folder f-24"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-2 f-w-400 text-muted">Documentos totales</h6>
                                    <h4 class="mb-0">{{ number_format($stats['documentos_totales']) }}</h4>
                                    <small class="text-success">{{ $stats['documentos_activos'] }} activos</small>
                                </div>
                                <div class="avtar avtar-lg bg-light-warning">
                                    <i class="ti ti-file f-24"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h6 class="mb-2 f-w-400 text-muted">Roles totales</h6>
                                    <h4 class="mb-0">{{ number_format($stats['roles_totales']) }}</h4>
                                </div>
                                <div class="avtar avtar-lg bg-light-danger">
                                    <i class="ti ti-shield-check f-24"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-xl-8">
                    <h5 class="mb-3">Últimas actividades registradas</h5>
                    <div class="card tbl-card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-borderless mb-0">
                                    <thead>
                                        <tr>
                                            <th>TÍTULO</th>
                                            <th>CATEGORÍA</th>
                                            <th>USUARIO</th>
                                            <th>FECHA EVENTO</th>
                                            <th>ESTADO</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($ultimasActividades as $actividad)
                                            <tr>
                                                <td>
                                                    <strong>{{ Str::limit($actividad->titulo, 30) }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ Str::limit($actividad->descripcion, 40) }}</small>
                                                </td>
                                                <td>
                                                    @if($actividad->categoria)
                                                        <span class="badge" style="background-color: {{ $actividad->categoria->color ?? '#6c757d' }}">
                                                            {{ $actividad->categoria->nombre }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary">Sin categoría</span>
                                                    @endif
                                                </td>
                                                <td>{{ $actividad->usuario->name ?? 'N/A' }}</td>
                                                <td>{{ $actividad->fecha_evento ? $actividad->fecha_evento->format('d/m/Y') : 'N/A' }}</td>
                                                <td>
                                                    @if($actividad->status == 1)
                                                        <span class="d-flex align-items-center gap-2">
                                                            <i class="fas fa-circle text-success f-10"></i>Activa
                                                        </span>
                                                    @else
                                                        <span class="d-flex align-items-center gap-2">
                                                            <i class="fas fa-circle text-danger f-10"></i>Inactiva
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">
                                                    <i class="ti ti-database-off f-24 mb-2"></i>
                                                    <br>
                                                    No hay actividades registradas
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-12 col-xl-4">
                    <h5 class="mb-3">Últimos documentos</h5>
                    <div class="card">
                        <div class="list-group list-group-flush">
                            @forelse($ultimosDocumentos as $documento)
                                <a href="#" class="list-group-item list-group-item-action">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <div class="avtar avtar-s rounded-circle 
                                                {{ $documento->status == 1 ? 'text-success bg-light-success' : 'text-danger bg-light-danger' }}">
                                                <i class="ti ti-file-text f-18"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="mb-1">{{ Str::limit($documento->nombre, 25) }}</h6>
                                            <p class="mb-0 text-muted">
                                                {{ $documento->categoria ? Str::limit($documento->categoria->nombre, 30) : 'Sin categoría' }}
                                            </p>
                                            <small class="text-muted">
                                                {{ $documento->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div class="flex-shrink-0 text-end">
                                            <small class="text-muted">{{ $documento->getTamanioFormateado() }}</small>
                                            <br>
                                            <span class="badge {{ $documento->status == 1 ? 'bg-success' : 'bg-danger' }}">
                                                {{ $documento->status == 1 ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    <i class="ti ti-file-off f-24 mb-2"></i>
                                    <br>
                                    No hay documentos registrados
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('resources/admin/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('resources/admin/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('resources/admin/js/pcoded.js') }}"></script>
    <script src="{{ asset('resources/admin/js/plugins/feather.min.js') }}"></script>

    <script>layout_change('light');</script>
    <script>change_box_container('false');</script>
    <script>layout_rtl_change('false');</script>
    <script>preset_change("preset-1");</script>
    <script>font_change("Public-Sans");</script>
@endpush