@extends('Client.layouts.client_layout')
@section('title', 'Legales - CCLETLAX')

@push('styles')
    <style>
        .document-group.nested-group {
            margin-left: 20px;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
            padding-left: 15px;
        }

        .document-group.nested-group .document-group-header {
            font-size: 0.95rem;
            padding: 10px 15px;
        }

        .document-group.nested-group .document-item {
            padding: 10px 15px;
            font-size: 0.9rem;
        }

        .document-group-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .document-group-content.show {
            max-height: 5000px;
            transition: max-height 0.5s ease-in;
        }

        .toggle-icon {
            transition: transform 0.3s ease;
        }

        .document-group .document-group {
            margin-top: 8px;
        }

        .document-group .document-group .document-group-header {
            background: rgba(255, 255, 255, 0.03);
        }

        .document-group .document-group .document-group .document-group-header {
            background: rgba(255, 255, 255, 0.02);
            font-size: 0.9rem;
        }

        [data-theme="dark"] #documentModal .modal-content {
            background-color: var(--color-surface, #1a1a1a);
            border: 1px solid var(--color-border, #333333);
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .modal-header {
            background-color: var(--color-raised, #242424);
            border-bottom: 1px solid var(--color-border, #333333);
        }

        [data-theme="dark"] #documentModal .modal-title {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
            opacity: 0.8;
        }

        [data-theme="dark"] #documentModal .btn-close:hover {
            opacity: 1;
        }

        [data-theme="dark"] #documentModal .modal-body {
            background-color: var(--color-surface, #1a1a1a);
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .spinner-border {
            color: var(--color-accent-turquoise, #2ec4b6) !important;
            border-color: currentColor transparent currentColor transparent;
        }

        [data-theme="dark"] #documentModal .modal-footer {
            background-color: var(--color-raised, #242424);
            border-top: 1px solid var(--color-border, #333333);
        }

        [data-theme="dark"] #documentModal .btn-secondary {
            background-color: var(--color-raised, #242424);
            border-color: var(--color-border, #333333);
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .btn-secondary:hover {
            background-color: #2a2a2a;
            border-color: #444444;
            color: #ffffff;
        }

        [data-theme="dark"] #documentModal .btn-primary {
            background-color: var(--color-main, #4a9d6f);
            border-color: var(--color-main, #4a9d6f);
            color: #ffffff;
        }

        [data-theme="dark"] #documentModal .btn-primary:hover {
            background-color: #3d8a5e;
            border-color: #3d8a5e;
            color: #ffffff;
        }

        [data-theme="dark"] #documentModal .btn i {
            color: inherit;
        }

        [data-theme="dark"] #documentModal .visually-hidden {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] .modal-backdrop {
            background-color: #000000;
            opacity: 0.7;
        }

        [data-theme="dark"] #documentModal .text-center {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .modal-content {
            box-shadow: var(--shadow-xl, 0 16px 48px rgba(0, 0, 0, 0.6));
        }

        [data-theme="dark"] #documentModal .document-preview {
            background-color: var(--color-raised, #242424);
            border-radius: 8px;
            padding: 1rem;
        }

        [data-theme="dark"] #documentModal .document-preview iframe {
            background-color: #ffffff;
            border-radius: 8px;
        }

        [data-theme="dark"] #documentModal .document-details {
            background-color: var(--color-surface, #1a1a1a);
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .text-muted {
            color: var(--color-text-secondary, #a0a0a0) !important;
        }

        [data-theme="dark"] #documentModal .document-details strong {
            color: var(--color-text, #e8e8e8);
            font-weight: 600;
        }

        [data-theme="dark"] #documentModal .document-details p {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .document-details p.text-muted {
            color: var(--color-text-secondary, #a0a0a0) !important;
        }

        [data-theme="dark"] #documentModal .document-details i.bi {
            color: var(--color-accent-turquoise, #2ec4b6);
        }

        [data-theme="dark"] #documentModal .document-details .row {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .document-details .col-md-4,
        [data-theme="dark"] #documentModal .document-details .col-md-6 {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .document-details .mb-2 {
            color: var(--color-text, #e8e8e8);
        }

        [data-theme="dark"] #documentModal .document-details .row.g-3 {
            border-top: 1px solid var(--color-border, #333333);
            padding-top: 1rem;
            margin-top: 1rem;
        }
    </style>
@endpush

@section('content')
    <main role="main">
        <section class="page-header" aria-labelledby="page-title">
            <div class="container">
                <div class="page-header-content reveal-on-scroll">
                    <h1 id="page-title" class="page-title">Marco legal</h1>
                    <p class="page-subtitle">Transparencia, normativas y documentación oficial</p>
                </div>
            </div>
        </section>

        <section class="legal-filter-section">
            <div class="container">
                <div class="legal-filter reveal-on-scroll">
                    @foreach($categoriasProcesadas as $index => $categoria)
                        <button class="filter-btn-category {{ $index === 0 ? 'active' : '' }}"
                            data-filter="{{ $categoria['slug'] }}">
                            <i class="bi {{ $categoria['icono'] }}"></i>
                            <span>{{ $categoria['nombre'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="legal-content-section">
            <div class="container">
                @foreach($categoriasProcesadas as $index => $categoria)


                    <div class="legal-section {{ $index === 0 ? 'active' : '' }}" id="{{ $categoria['slug'] }}-section"
                        data-category="{{ $categoria['slug'] }}">
                        @if($categoria['anios_disponibles']->isNotEmpty())
                            <div class=" mb-3 text-center">
                                <strong>Filtrar por año:</strong>
                                <div class="legal-filter d-flex flex-wrap mt-2" data-filter-group="year-{{ $categoria['id'] }}">
                                    <button class="filter-btn-year active" data-year="todos"> {{-- ¡Sin clase 'filter-btn'! --}}
                                        <span>Todos</span>
                                    </button>
                                    @foreach($categoria['anios_disponibles'] as $anio)
                                        <button class="filter-btn-year" data-year="{{ $anio }}"> {{-- ¡Sin clase 'filter-btn'! --}}
                                            <span>{{ $anio }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="glass-card reveal-on-scroll">
                                    <h2 class="section-title mb-4">
                                        <i class="bi {{ $categoria['icono'] }}-fill me-2"></i>
                                        {{ $categoria['nombre'] }}
                                    </h2>
                                    <p class="section-description">
                                        {{ $categoria['descripcion'] ?? 'Explora los documentos legales y normativas relacionadas con ' . strtolower($categoria['nombre']) . '.' }}
                                    </p>

                                    @foreach($categoria['documentos'] as $documento)
                                        <a href="#" class="document-item document-item-filterable"
                                            onclick="verDocumento(event, {{ $documento['id'] }})"
                                            data-year-doc="{{ $documento['anio'] ?? 'na'}}">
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
                                                        {{ $documento['trimestre'] }}
                                                    @endif
                                                </span>
                                            </div>
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            @if(count($categoria['arbol']) > 0)
                                @foreach($categoria['arbol'] as $subcategoria)
                                    <div class="col-lg-6">
                                        @include('Client.partials.categoria-card', ['categoria' => $subcategoria])
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <div class="alert alert-info" role="alert">
                                        <i class="bi bi-info-circle me-2"></i>
                                        No hay documentos disponibles en esta categoría.
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

    <div class="modal fade" id="documentModal" tabindex="-1" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentModalLabel">Vista Previa del Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="documentModalBody" style="min-height: 400px;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <a href="#" id="btnDescargar" class="btn btn-primary" target="_blank">
                        <i class="bi bi-download me-2"></i>Descargar
                    </a>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.filter-btn-category').forEach(btn => {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('.filter-btn-category').forEach(b => b.classList.remove('active')); // <-- También aquí
                        document.querySelectorAll('.legal-section').forEach(s => s.classList.remove('active'));
                        this.classList.add('active');
                        const filter = this.getAttribute('data-filter');
                        const section = document.getElementById(`${filter}-section`);

                        if (section) {
                            section.classList.add('active');
                        }
                    });
                });

                document.querySelectorAll('.filter-btn-year').forEach(btn => {
                    btn.addEventListener('click', function (e) {
                        e.preventDefault();

                        const clickedYear = this.getAttribute('data-year');
                        const buttonGroup = this.closest('.legal-filter');
                        buttonGroup.querySelectorAll('.filter-btn-year').forEach(b => {
                            b.classList.remove('active');
                        });
                        this.classList.add('active');

                        const contentSection = this.closest('.legal-section');
                        if (!contentSection) return;

                        const allDocuments = contentSection.querySelectorAll('.document-item-filterable');

                        allDocuments.forEach(doc => {
                            const docYear = doc.getAttribute('data-year-doc');

                            if (clickedYear === 'todos' || docYear === clickedYear) {
                                doc.style.display = 'flex'; // O 'block', según tu CSS
                            } else {
                                doc.style.display = 'none';
                            }
                        });
                    });
                });
            });
            function toggleDocumentGroup(groupId) {
                const content = document.getElementById(groupId);
                if (!content) return;

                const header = content.previousElementSibling;
                const toggleIcon = header.querySelector('.toggle-icon');

                if (content.classList.contains('show')) {
                    content.classList.remove('show');
                    if (toggleIcon) {
                        toggleIcon.style.transform = 'rotate(0deg)';
                    }
                } else {
                    content.classList.add('show');
                    if (toggleIcon) {
                        toggleIcon.style.transform = 'rotate(180deg)';
                    }
                }
            }

            async function verDocumento(event, documentoId) {
                event.preventDefault();

                const modalEl = document.getElementById('documentModal');
                const modal = new bootstrap.Modal(modalEl);
                const modalBody = document.getElementById('documentModalBody');
                const btnDescargar = document.getElementById('btnDescargar');
                const modalTitle = document.getElementById('documentModalLabel');

                modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-3 text-muted">Cargando documento...</p>
                </div>
            `;

                modal.show();

                try {
                    const response = await fetch(`/legales/documento/${documentoId}`);
                    const data = await response.json();

                    if (data.success) {
                        const doc = data.documento;

                        modalTitle.textContent = doc.nombre;
                        btnDescargar.href = doc.archivo.download;

                        const extension = doc.archivo.preview.split('.').pop().toLowerCase();
                        
                        const previewableFormats = ['pdf'];
                        const officeFormats = ['xlsx', 'xls', 'docx', 'doc', 'pptx', 'ppt'];
                        const imageFormats = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];

                        let previewHTML = '';

                        if (previewableFormats.includes(extension)) {
                            previewHTML = `
                            <div class="document-preview mb-3">
                                <iframe src="${doc.archivo.preview}"
                                        style="width: 100%; height: 600px; border: none; border-radius: 8px; background-color: #f5f5f5;"
                                        allowfullscreen>
                                </iframe>
                            </div>
                        `;
                        } else if (officeFormats.includes(extension)) {
                            const encodedUrl = encodeURIComponent(doc.archivo.preview);
                            previewHTML = `
                            <div class="document-preview mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; padding: 48px; text-align: center;">
                                <div style="background: white; border-radius: 16px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
                                    <i class="bi bi-file-earmark-excel" style="font-size: 80px; color: #217346; margin-bottom: 24px; display: block;"></i>
                                    <h4 style="color: #333; margin-bottom: 16px; font-weight: 600;">Archivo de ${extension.toUpperCase()}</h4>
                                    <p style="color: #666; margin-bottom: 32px; font-size: 15px;">Este tipo de archivo no se puede previsualizar en el navegador.<br>Descárgalo para ver su contenido completo.</p>
                                    <a href="${doc.archivo.download}" class="btn btn-primary btn-lg" style="padding: 12px 32px; font-size: 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                        <i class="bi bi-download"></i>
                                        Descargar ${extension.toUpperCase()}
                                    </a>
                                </div>
                            </div>
                        `;
                        } else if (imageFormats.includes(extension)) {
                            previewHTML = `
                            <div class="document-preview mb-3">
                                <img src="${doc.archivo.preview}" 
                                     alt="${doc.nombre}"
                                     style="width: 100%; max-height: 600px; object-fit: contain; border-radius: 8px; background-color: #f5f5f5;">
                            </div>
                        `;
                        } else {
                            const iconMap = {
                                'zip': 'bi-file-earmark-zip',
                                'rar': 'bi-file-earmark-zip',
                                'txt': 'bi-file-earmark-text',
                                'csv': 'bi-file-earmark-spreadsheet',
                                'xml': 'bi-file-earmark-code',
                                'json': 'bi-file-earmark-code'
                            };

                            const icon = iconMap[extension] || 'bi-file-earmark';

                            previewHTML = `
                            <div class="document-preview mb-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 12px; padding: 48px; text-align: center;">
                                <div style="background: white; border-radius: 16px; padding: 40px; box-shadow: 0 8px 32px rgba(0,0,0,0.1);">
                                    <i class="bi ${icon}" style="font-size: 80px; color: #e74c3c; margin-bottom: 24px; display: block;"></i>
                                    <h4 style="color: #333; margin-bottom: 16px; font-weight: 600;">Archivo ${extension.toUpperCase()}</h4>
                                    <p style="color: #666; margin-bottom: 32px; font-size: 15px;">Vista previa no disponible para este formato.<br>Descarga el archivo para acceder a su contenido.</p>
                                    <a href="${doc.archivo.download}" class="btn btn-danger btn-lg" style="padding: 12px 32px; font-size: 16px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                                        <i class="bi bi-download"></i>
                                        Descargar archivo
                                    </a>
                                </div>
                            </div>
                        `;
                        }

                        modalBody.innerHTML = `
                        ${previewHTML}
                        <div class="document-details">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <p class="mb-2"><strong><i class="bi bi-info-circle me-2"></i>Descripción:</strong></p>
                                    <p class="text-muted">${doc.descripcion || 'N/A'}</p>
                                </div>
                                <div class="col-md-6">
                                    <p class="mb-2"><strong><i class="bi bi-folder me-2"></i>Categoría:</strong></p>
                                    <p class="text-muted">${doc.categoria.ruta}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-file-earmark me-2"></i>Formato:</strong></p>
                                    <p class="text-muted">${extension.toUpperCase()}</p>
                                </div>
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-hdd me-2"></i>Tamaño:</strong></p>
                                    <p class="text-muted">${doc.tamanio}</p>
                                </div>
                                ${doc.fecha ? `
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-calendar me-2"></i>Fecha:</strong></p>
                                    <p class="text-muted">${doc.fecha}</p>
                                </div>
                                ` : ''}
                                ${doc.version ? `
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-tag me-2"></i>Versión:</strong></p>
                                    <p class="text-muted">${doc.version}</p>
                                </div>
                                ` : ''}
                                ${doc.anio ? `
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-calendar-check me-2"></i>Año:</strong></p>
                                    <p class="text-muted">${doc.anio}</p>
                                </div>
                                ` : ''}
                                ${doc.trimestre ? `
                                <div class="col-md-4">
                                    <p class="mb-2"><strong><i class="bi bi-calendar3 me-2"></i>Trimestre:</strong></p>
                                    <p class="text-muted">Q${doc.trimestre}</p>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    `;
                    } else {
                        throw new Error(data.message || 'Error al cargar documento');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    modalBody.innerHTML = `
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Error al cargar el documento. Por favor, intente nuevamente.
                    </div>
                `;
                }
            }

            function downloadDocument(event, documentName) {
                event.preventDefault();
                event.currentTarget.click();
            }
        </script>
    @endpush
@endsection