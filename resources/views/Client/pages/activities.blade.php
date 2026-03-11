@extends('Client.layouts.client_layout')
@section('title', 'Actividades - CCLETLAX')

@push('styles')
    <link rel="stylesheet" href="{{ asset('resources/client/css/activities.css') }}">
@endpush

@section('content')
    <main role="main">
        <section class="page-header" aria-labelledby="page-title">
            <div class="container">
                <div class="page-header-content reveal-on-scroll">
                    <h1 id="page-title" class="page-title">Nuestras actividades</h1>
                    <p class="page-subtitle">Momentos que definen nuestro compromiso y dedicación</p>
                </div>
            </div>
        </section>

        <section class="activities-filter-section">
            <div class="container">
                <div class="activities-filter reveal-on-scroll">
                    <button class="filter-btn active" data-filter="all">
                        <i class="bi bi-grid"></i>
                        <span>Todas</span>
                    </button>
                    @foreach($categorias as $categoria)
                        <button class="filter-btn" data-filter="{{ Str::slug($categoria->nombre) }}">
                            <i class="bi bi-{{ $categoria->icono ?? 'circle' }}"></i>
                            <span>{{ $categoria->nombre }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="activities-gallery-section">
            <div class="container">
                <div class="activities-masonry" id="activities-grid">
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
                                        <iframe width="100%" height="315" src="{{ $embedUrl }}" title="{{ $actividad->titulo }}"
                                            frameborder="0"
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
                    @endforeach
                </div>

                @if($actividades->hasMorePages())
                    <div class="text-center mt-5 reveal-on-scroll">
                        <button class="btn btn-primary btn-lg" id="load-more-btn" data-page="2">
                            <span>Cargar Más Actividades</span>
                            <i class="bi bi-arrow-down-circle"></i>
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <div id="activity-modal-container"></div>
    </main>
@endsection

@push('scripts')
    <script>
        window.actividadesData = @json($actividadesData);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            initializeFilters();
            initializeLoadMore();
            initializeRevealOnScroll();
        });

        function initializeFilters() {
            const filterButtons = document.querySelectorAll('.filter-btn');
            const activityItems = document.querySelectorAll('.activity-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const filter = this.getAttribute('data-filter');

                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    this.classList.add('active');

                    activityItems.forEach(item => {
                        const category = item.getAttribute('data-category');

                        if (filter === 'all' || category === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 10);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
        }

        function initializeLoadMore() {
            const loadMoreBtn = document.getElementById('load-more-btn');

            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', function () {
                    const page = parseInt(this.getAttribute('data-page'));
                    const activeFilter = document.querySelector('.filter-btn.active');
                    const categoria = activeFilter ? activeFilter.getAttribute('data-filter') : 'all';

                    const originalHTML = this.innerHTML;
                    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Cargando...';
                    this.disabled = true;

                    fetch(`/actividades/load-more?page=${page}&categoria=${categoria}`, {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.html) {
                                const grid = document.getElementById('activities-grid');
                                const tempDiv = document.createElement('div');
                                tempDiv.innerHTML = data.html;

                                Array.from(tempDiv.children).forEach(item => {
                                    grid.appendChild(item);
                                });

                                this.setAttribute('data-page', page + 1);

                                if (!data.hasMore) {
                                    this.style.display = 'none';
                                }

                                initializeRevealOnScroll();
                            }

                            this.innerHTML = originalHTML;
                            this.disabled = false;
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            this.innerHTML = originalHTML;
                            this.disabled = false;
                            alert('Error al cargar más actividades');
                        });
                });
            }
        }

        function openActivityModal(activityId) {
            const activity = window.actividadesData.find(a => a.id === activityId);

            if (!activity) {
                console.error('Actividad no encontrada');
                return;
            }

            const modalHTML = createActivityModalHTML(activity);

            const container = document.getElementById('activity-modal-container');
            container.innerHTML = modalHTML;

            document.body.style.overflow = 'hidden';
            setupModalEventListeners();
        }

        function createActivityModalHTML(activity) {
            const hasVideo = activity.video_embed;
            const hasImage = activity.fotografia_url;

            return `
                            <div class="activity-modal-overlay" onclick="closeActivityModal(event)">
                                <div class="activity-modal" onclick="event.stopPropagation()">
                                    <!-- Close Button -->
                                    <button class="modal-close-btn" onclick="closeActivityModal()">
                                        <i class="bi bi-x"></i>
                                    </button>

                                    <!-- Newspaper Header -->
                                    <div class="modal-newspaper-header">
                                        <div class="modal-newspaper-masthead">
                                            <div class="modal-newspaper-logo">CCLETLAX</div>
                                            <div class="modal-newspaper-tagline">Centro de Conciliación Laboral del Estado de Tlaxcala</div>
                                        </div>
                                        <div class="modal-newspaper-divider"></div>
                                        <h2 class="modal-header-title">${activity.titulo}</h2>
                                        <div class="modal-header-meta">
                                            <div class="modal-meta-item">
                                                <i class="bi bi-calendar3"></i>
                                                <span>${activity.fecha_evento_completa}</span>
                                            </div>
                                            ${activity.ubicacion ? `
                                                <div class="modal-meta-item">
                                                    <i class="bi bi-geo-alt"></i>
                                                    <span>${activity.ubicacion}</span>
                                                </div>
                                            ` : ''}
                                            <span class="modal-category-badge" style="background-color: ${activity.categoria.color}">
                                                ${activity.categoria.nombre}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Modal Body -->
                                    <div class="modal-body">
                                        <!-- Feature Media -->
                                        ${hasImage ? `
                                            <div class="modal-feature-media">
                                                <img src="${activity.fotografia_url}" 
                                                     alt="${activity.titulo}" 
                                                     class="modal-feature-image">
                                            </div>
                                        ` : ''}

                                        ${hasVideo && !hasImage ? `
                                            <div class="modal-feature-media">
                                                <div class="modal-video-wrapper">
                                                    <iframe width="100%" height="100%"
                                                        src="${activity.video_embed}"
                                                        title="${activity.titulo}" 
                                                        frameborder="0"
                                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                        referrerpolicy="strict-origin-when-cross-origin" 
                                                        allowfullscreen>
                                                    </iframe>
                                                </div>
                                            </div>
                                        ` : ''}

                                        <!-- Article Content -->
                                        <div class="modal-article-content modal-content-fade-in">
                                            ${activity.descripcion ? `
                                                <div class="modal-article-body">
                                                    <p>${activity.descripcion}</p>
                                                </div>
                                            ` : `
                                                <div class="modal-article-body">
                                                    <p>Esta actividad forma parte de nuestro compromiso continuo con la transparencia, 
                                                    la justicia laboral y el fortalecimiento de nuestra comunidad.</p>
                                                </div>
                                            `}

                                            ${hasVideo && hasImage ? `
                                                <div class="modal-feature-media mt-4">
                                                    <div class="modal-video-wrapper">
                                                        <iframe width="100%" height="100%"
                                                            src="${activity.video_embed}"
                                                            title="${activity.titulo} - Video" 
                                                            frameborder="0"
                                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                            referrerpolicy="strict-origin-when-cross-origin" 
                                                            allowfullscreen>
                                                        </iframe>
                                                    </div>
                                                </div>
                                            ` : ''}
                                        </div>
                                    </div>

                                    <!-- Modal Footer -->
                                    <div class="modal-footer">
                                        <div class="modal-footer-info">
                                            <div>
                                                <strong>Publicado por:</strong> ${activity.usuario.nombre}
                                            </div>
                                            <div class="modal-share-buttons">
                                                <button class="modal-share-btn" onclick="shareActivity('facebook', ${activity.id})" title="Compartir en Facebook">
                                                    <i class="bi bi-facebook"></i>
                                                </button>
                                                <button class="modal-share-btn" onclick="shareActivity('twitter', ${activity.id})" title="Compartir en Twitter">
                                                    <i class="bi bi-twitter"></i>
                                                </button>
                                                <button class="modal-share-btn" onclick="shareActivity('whatsapp', ${activity.id})" title="Compartir en WhatsApp">
                                                    <i class="bi bi-whatsapp"></i>
                                                </button>
                                                <button class="modal-share-btn" onclick="copyActivityLink(${activity.id})" title="Copiar enlace">
                                                    <i class="bi bi-link-45deg"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
        }

        function setupModalEventListeners() {
            document.addEventListener('keydown', handleEscKey);
        }

        function handleEscKey(e) {
            if (e.key === 'Escape') {
                closeActivityModal();
            }
        }

        function closeActivityModal(event) {
            if (event && event.target.classList.contains('activity-modal-overlay')) {
                performModalClose();
            } else if (!event) {
                performModalClose();
            }
        }

        function performModalClose() {
            const overlay = document.querySelector('.activity-modal-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    const container = document.getElementById('activity-modal-container');
                    container.innerHTML = '';
                    document.body.style.overflow = '';
                    document.removeEventListener('keydown', handleEscKey);
                }, 300);
            }
        }

        function shareActivity(platform, activityId) {
            const url = encodeURIComponent(window.location.href);
            const activity = window.actividadesData.find(a => a.id === activityId);
            const text = encodeURIComponent(activity ? activity.titulo : 'Actividad CCLETLAX');

            let shareUrl = '';

            switch (platform) {
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case 'twitter':
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}`;
                    break;
                case 'whatsapp':
                    shareUrl = `https://wa.me/?text=${text}%20${url}`;
                    break;
            }

            if (shareUrl) {
                window.open(shareUrl, '_blank', 'width=600,height=400');
            }
        }

        function copyActivityLink(activityId) {
            const url = window.location.href;

            if (navigator.clipboard) {
                navigator.clipboard.writeText(url).then(() => {
                    showCopyNotification();
                }).catch(err => {
                    console.error('Error al copiar:', err);
                    fallbackCopyText(url);
                });
            } else {
                fallbackCopyText(url);
            }
        }

        function fallbackCopyText(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            document.body.appendChild(textArea);
            textArea.select();

            try {
                document.execCommand('copy');
                showCopyNotification();
            } catch (err) {
                console.error('Error al copiar:', err);
            }

            document.body.removeChild(textArea);
        }

        function showCopyNotification() {
            const notification = document.createElement('div');
            notification.className = 'copy-notification';
            notification.innerHTML = '<i class="bi bi-check-circle"></i> Enlace copiado al portapapeles';
            notification.style.cssText = `
                            position: fixed;
                            bottom: 30px;
                            right: 30px;
                            background: #10b981;
                            color: white;
                            padding: 15px 25px;
                            border-radius: 8px;
                            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                            z-index: 99999;
                            display: flex;
                            align-items: center;
                            gap: 10px;
                            font-weight: 500;
                            animation: slideInUp 0.3s ease;
                        `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutDown 0.3s ease';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        function initializeRevealOnScroll() {
            const revealElements = document.querySelectorAll('.reveal-on-scroll');

            const revealOnScroll = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('revealed');
                        revealOnScroll.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });

            revealElements.forEach(element => {
                revealOnScroll.observe(element);
            });
        }

        const style = document.createElement('style');
        style.textContent = `
                        @keyframes slideInUp {
                            from {
                                transform: translateY(100%);
                                opacity: 0;
                            }
                            to {
                                transform: translateY(0);
                                opacity: 1;
                            }
                        }

                        @keyframes slideOutDown {
                            from {
                                transform: translateY(0);
                                opacity: 1;
                            }
                            to {
                                transform: translateY(100%);
                                opacity: 0;
                            }
                        }

                        .activity-item {
                            transition: opacity 0.3s ease, transform 0.3s ease;
                        }

                        .reveal-on-scroll {
                            opacity: 0;
                            transform: translateY(30px);
                            transition: opacity 0.6s ease, transform 0.6s ease;
                        }

                        .reveal-on-scroll.revealed {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    `;
        document.head.appendChild(style);
    </script>
@endpush