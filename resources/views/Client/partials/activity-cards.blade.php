@foreach($actividades as $index => $actividad)
    @php
        $hasVideo = !empty($actividad->video_url);
        $hasImage = !empty($actividad->fotografia);
        $embedUrl = $hasVideo ? \App\Helpers\VideoHelper::getEmbedUrl($actividad->video_url) : null;
        $categorySlug = Str::slug($actividad->categoria->nombre ?? 'general');

        $itemClass = ($index % 5 == 0) ? 'activity-large' : '';
        if ($hasVideo && !$hasImage) {
            $itemClass .= ' activity-video';
        }
    @endphp

    <article class="activity-item {{ $itemClass }}" data-category="{{ $categorySlug }}">
        <div class="activity-card glass-card reveal-on-scroll">
            @if($hasVideo && !$hasImage)
                <div class="activity-video-wrapper">
                    <iframe width="100%" height="315" src="{{ $embedUrl }}" title="{{ $actividad->titulo }}" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen loading="lazy">
                    </iframe>
                </div>
            @elseif($hasImage)
                <div class="activity-image">
                    <img src="{{ $actividad->fotografia_url }}" alt="{{ $actividad->titulo }}" loading="lazy">
                    <div class="activity-overlay">
                        <button class="activity-view-btn" onclick="openActivityModal({{ $actividad->id }})">
                            <i class="bi bi-eye"></i>
                            <span>Ver detalles</span>
                        </button>
                    </div>
                </div>
            @endif

            <div class="activity-content">
                <div class="activity-meta">
                    <span class="activity-category"
                        style="background-color: {{ $actividad->categoria->color ?? '#6366f1' }}">
                        {{ $actividad->categoria->nombre ?? 'General' }}
                    </span>
                    <span class="activity-date">
                        {{ $actividad->fecha_evento->format('d M Y') }}
                    </span>
                </div>
                <h3 class="activity-title">{{ $actividad->titulo }}</h3>

                <div class="activity-stats">
                    @if($actividad->ubicacion)
                        <span><i class="bi bi-geo-alt"></i> {{ $actividad->ubicacion }}</span>
                    @endif
                    <button class="btn-link-primary" onclick="openActivityModal({{ $actividad->id }})">
                        Leer más <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </article>

    @push('scripts')
        <script>
            if (!window.actividadesData) {
                window.actividadesData = [];
            }
            window.actividadesData.push({
                id: {{ $actividad->id }},
                titulo: @json($actividad->titulo),
                descripcion: @json($actividad->descripcion),
                ubicacion: @json($actividad->ubicacion),
                fecha_evento: "{{ $actividad->fecha_evento->format('d M Y') }}",
                fecha_evento_completa: "{{ $actividad->fecha_evento->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}",
                fotografia_url: @json($actividad->fotografia_url),
                video_url: @json($actividad->video_url),
                video_embed: @json(\App\Helpers\VideoHelper::getEmbedUrl($actividad->video_url)),
                categoria: {
                    nombre: @json($actividad->categoria->nombre ?? 'General'),
                    color: @json($actividad->categoria->color ?? '#6366f1')
                },
                usuario: {
                    nombre: @json($actividad->usuario->name ?? 'CCLETLAX')
                }
            });
        </script>
    @endpush
@endforeach