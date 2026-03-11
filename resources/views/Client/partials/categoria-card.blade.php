<article class="legal-card glass-card reveal-on-scroll">
    <div class="legal-card-header">
        <i class="bi {{ $categoria['icono'] }}"></i>
        <h3>{{ $categoria['nombre'] }}</h3>
    </div>

    <div class="document-list">
        {{-- Si tiene hijos (subcategorías), renderizarlos como grupos --}}
        @if(count($categoria['hijos']) > 0)
            @foreach($categoria['hijos'] as $hijo)
                <div class="document-group">
                    <button class="document-group-header" onclick="toggleDocumentGroup('group-{{ $hijo['id'] }}')">
                        <i class="bi {{ $hijo['icono'] }}"></i>
                        <span>{{ $hijo['nombre'] }}</span>
                        <i class="bi bi-chevron-down toggle-icon"></i>
                    </button>
                    <div class="document-group-content" id="group-{{ $hijo['id'] }}">
                        {{-- Documentos del hijo --}}
                        @if(count($hijo['documentos']) > 0)
                            @foreach($hijo['documentos'] as $documento)
                                <a href="#"
                                class="document-item"
                                data-year-doc="{{ $documento['anio'] ?? 'na' }}"
                                onclick="verDocumento(event, {{ $documento['id'] }})">
                                    <i class="bi bi-file-pdf"></i>
                                    <div class="document-info">
                                        <span class="document-name">{{ $documento['nombre'] }}</span>
                                        <span class="document-meta">
                                            {{ $documento['descripcion'] ? Str::limit($documento['descripcion'], 50) : '' }}
                                            @if($documento['tamanio'])
                                                • {{ $documento['tamanio'] }}
                                            @endif
                                            @if($documento['anio'])
                                                • {{ $documento['anio'] }}
                                            @endif
                                            @if($documento['trimestre'])
                                                • {{ $documento['trimestre'] }}
                                            @endif
                                        </span>
                                    </div>
                                    <i class="bi bi-download"></i>
                                </a>
                            @endforeach
                        @endif

                        {{-- Si el hijo tiene sus propios hijos, renderizarlos recursivamente --}}
                        @if(count($hijo['hijos']) > 0)
                            @foreach($hijo['hijos'] as $nieto)
                                <div class="document-group nested-group">
                                    <button class="document-group-header" onclick="toggleDocumentGroup('group-{{ $nieto['id'] }}')">
                                        <i class="bi {{ $nieto['icono'] }}"></i>
                                        <span>{{ $nieto['nombre'] }}</span>
                                        <i class="bi bi-chevron-down toggle-icon"></i>
                                    </button>
                                    <div class="document-group-content" id="group-{{ $nieto['id'] }}">
                                        @if(count($nieto['documentos']) > 0)
                                            @foreach($nieto['documentos'] as $documento)
                                                    <a href="#"
                                                        class="document-item document-item-filterable"
                                                        onclick="verDocumento(event, {{ $documento['id'] }})"
                                                        data-year-doc="{{ $documento['anio'] ?? 'na'}}"
                                                    >
                                                    <i class="bi bi-file-pdf"></i>
                                                    <div class="document-info">
                                                        <span class="document-name">{{ $documento['nombre'] }}</span>
                                                        <span class="document-meta">
                                                            {{ $documento['descripcion'] ? Str::limit($documento['descripcion'], 50) : '' }}
                                                            @if($documento['tamanio'])
                                                                • {{ $documento['tamanio'] }}
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <i class="bi bi-download"></i>
                                                </a>
                                            @endforeach
                                        @endif

                                        {{-- Recursión para niveles más profundos --}}
                                        @if(count($nieto['hijos']) > 0)
                                            @each('Client.partials.categoria-subnivel', $nieto['hijos'], 'subnivel')
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Documentos directos de esta categoría (sin subcategorías) --}}
        @if(count($categoria['documentos']) > 0 && count($categoria['hijos']) === 0)
            @foreach($categoria['documentos'] as $documento)
                <a href="#"
                    class="document-item document-item-filterable"
                    onclick="verDocumento(event, {{ $documento['id'] }})"
                    data-year-doc="{{ $documento['anio'] ?? 'na'}}"
                >
                    <i class="bi bi-file-pdf"></i>
                    <div class="document-info">
                        <span class="document-name">{{ $documento['nombre'] }}</span>
                        <span class="document-meta">
                            {{ $documento['descripcion'] ? Str::limit($documento['descripcion'], 50) : '' }}
                            @if($documento['tamanio'])
                                • {{ $documento['tamanio'] }}
                            @endif
                            @if($documento['anio'])
                                • {{ $documento['anio'] }}
                            @endif
                            @if($documento['trimestre'])
                                Q{{ $documento['trimestre'] }}
                            @endif
                        </span>
                    </div>
                    <i class="bi bi-download"></i>
                </a>
            @endforeach
        @endif

        {{-- Si no tiene ni hijos ni documentos --}}
        @if(count($categoria['hijos']) === 0 && count($categoria['documentos']) === 0)
            <div class="text-center py-3">
                <small class="text-muted">
                    <i class="bi bi-inbox me-2"></i>
                    No hay documentos disponibles
                </small>
            </div>
        @endif
    </div>
</article>
