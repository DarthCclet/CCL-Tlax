<div class="document-group nested-group">
    <button class="document-group-header" onclick="toggleDocumentGroup('group-{{ $subnivel['id'] }}')">
        <i class="bi {{ $subnivel['icono'] }}"></i>
        <span>{{ $subnivel['nombre'] }}</span>
        <i class="bi bi-chevron-down toggle-icon"></i>
    </button>
    <div class="document-group-content" id="group-{{ $subnivel['id'] }}">
        {{-- Documentos del subnivel --}}
        @if(count($subnivel['documentos']) > 0)
            @foreach($subnivel['documentos'] as $documento)
                <a href="#" class="document-item"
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
                        </span>
                    </div>
                    <i class="bi bi-download"></i>
                </a>
            @endforeach
        @endif

        {{-- Recursión para hijos del subnivel --}}
        @if(count($subnivel['hijos']) > 0)
            @each('Client.partials.categoria-subnivel', $subnivel['hijos'], 'subnivel')
        @endif

        {{-- Si no tiene contenido --}}
        @if(count($subnivel['documentos']) === 0 && count($subnivel['hijos']) === 0)
            <div class="text-center py-2">
                <small class="text-muted">Sin documentos</small>
            </div>
        @endif
    </div>
</div>
