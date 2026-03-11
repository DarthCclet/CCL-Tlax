@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" id="main-font-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">
    <style>
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .loading-overlay.active {
            display: flex;
        }
        .file-preview {
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            display: none;
        }
        .file-preview.show {
            display: block;
        }
    </style>
@endpush

@section('content')

@php
    $user = auth()->user();
    
    if ($user->hasRole('administrador')) {
        $route = 'admin-index';
        $role = 'admin';
    } elseif ($user->hasRole('juridico')) {
        $route = 'juridico-documents';
        $role = 'juridico';
    } elseif ($user->hasRole('notificador')) {
        $route = 'notificador-documents';
        $role = 'notificador';
    } elseif ($user->hasRole('contador')) {
        $route = 'contador-documents';
        $role = 'contador';
    } else {
        $route = 'dashboard';
    }
@endphp

    <div class="loading-overlay" id="loadingOverlay">
        <div class="spinner-border text-light" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <div class="pc-container">
        <div class="pc-content">
            @include('AuthUser.components.breadcrumb', [
                'title' => 'Documentos',
                'breadcrumbs' => [
                    ['title' => 'Inicio', 'route' => $route],
                    ['title' => 'Tablero', 'route' => $route],
                    ['title' => 'Documentos', 'active' => true]
                ]
            ])
            
            <div class="row">
                <div class="col-sm-12">
                    <div class="card">
                        <div class="card-body">
                            <form id="createDocumentForm" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Nombre del documento <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="nombre" id="nombre" 
                                                           placeholder="Ingresa el nombre del documento" required>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Descripción del documento</label>
                                                    <textarea class="form-control" name="descripcion" id="descripcion" 
                                                              rows="3" placeholder="Ingresa una descripción"></textarea>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Año <span class="text-danger">*</span></label>
                                                    <input type="number" class="form-control" name="anio" id="anio" 
                                                           min="1900" max="2100" value="{{ date('Y') }}" required>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Trimestre</label>
                                                    <select class="form-select" name="trimestre" id="trimestre">
                                                        <option value="">Ninguno</option>
                                                        <option value="1">Trimestre 1</option>
                                                        <option value="2">Trimestre 2</option>
                                                        <option value="3">Trimestre 3</option>
                                                        <option value="4">Trimestre 4</option>
                                                    </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Fecha</label>
                                                    <input type="date" class="form-control" name="fecha" id="fecha">
                                                    <div class="invalid-feedback"></div>
                                                </div>

                                                <div class="form-group mt-3">
                                                    <label for="drive_link">Enlace de Respaldo (Google Drive)</label>
                                                    <div class="input-group">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i class="fab fa-google-drive text-success"></i></span>
                                                        </div>
                                                        <input type="text" class="form-control" id="drive_link" name="drive_link" 
                                                            placeholder="Se generará automáticamente al guardar" readonly>
                                                    </div>
                                                    <small class="text-muted">No necesitas llenar esto, el sistema lo hará por ti.</small>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Categoría <span class="text-danger">*</span></label>
                                                    <select class="form-select" name="categoria_id" id="categoria_id" required>
                                                        <option value="">Selecciona una categoría</option>
                                                    </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                                    <select class="form-select" name="status" id="status" required>
                                                        <option value="1" selected>Activo</option>
                                                        <option value="0">Inactivo</option>
                                                    </select>
                                                    <div class="invalid-feedback"></div>
                                                </div>
                                                
                                                <div class="form-group mb-3">
                                                    <p><span class="text-danger">*</span> Tamaño máximo: 50MB</p>
                                                    <label class="btn btn-outline-secondary" for="archivo">
                                                        <i class="ti ti-upload me-2"></i> Sube tu archivo
                                                    </label>
                                                    <input type="file" id="archivo" name="archivo" class="d-none" required>
                                                    <div class="invalid-feedback"></div>
                                                    <div class="file-preview" id="filePreview">
                                                        <strong>Archivo seleccionado:</strong>
                                                        <p class="mb-0" id="fileName"></p>
                                                        <p class="mb-0 text-muted" id="fileSize"></p>
                                                    </div>
                                                </div>
                                                
                                                <div class="text-end btn-page mb-0 mt-4">
                                                    @auth
                                                        @if(auth()->user()->hasRole('administrador'))
                                                            <a href="{{ route('admin-documents') }}" class="btn btn-outline-secondary">Cancelar</a>
                                                        @elseif(auth()->user()->hasRole('juridico'))
                                                            <a href="{{ route('juridico-documents') }}" class="btn btn-outline-secondary">Cancelar</a>
                                                        @endif
                                                    @endauth
                                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                                        <i class="ti ti-upload"></i> Registrar y subir
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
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

    <script>
        layout_change('light');
        change_box_container('false');
        layout_rtl_change('false');
        preset_change("preset-1");
        font_change("Public-Sans");

        const userRole = '{{ $role }}';

        document.addEventListener('DOMContentLoaded', function() {
            cargarCategorias();
            
            document.getElementById('archivo').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    document.getElementById('fileName').textContent = file.name;
                    document.getElementById('fileSize').textContent = formatFileSize(file.size);
                    document.getElementById('filePreview').classList.add('show');
                }
            });
            
            document.getElementById('createDocumentForm').addEventListener('submit', handleSubmit);
        });

        function showLoading() {
            document.getElementById('loadingOverlay').classList.add('active');
            document.getElementById('submitBtn').disabled = true;
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.remove('active');
            document.getElementById('submitBtn').disabled = false;
        }

        function cargarCategorias() {
            fetch(`/${userRole}/api/categorias`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('categoria_id');
                        select.innerHTML = '<option value="">Selecciona una categoría</option>';
                        
                        data.categorias.forEach(cat => {
                            const option = document.createElement('option');
                            option.value = cat.id;
                            option.textContent = cat.nombre;
                            select.appendChild(option);
                        });
                    }
                })
                .catch(error => {
                    console.error('Error al cargar categorías:', error);
                    mostrarError('Error al cargar las categorías');
                });
        }

        function handleSubmit(e) {
            e.preventDefault();
            
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');
            
            const formData = new FormData(e.target);
            
            showLoading();
            
            fetch(`/${userRole}/documents/store`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                
                if (data.success) {
                    mostrarExito(data.message);
                    
                    setTimeout(() => {
                        window.location.href = `/${userRole}/documents`;
                    }, 1500);
                } else {
                    if (data.errors) {
                        for (let field in data.errors) {
                            const input = document.getElementById(field);
                            if (input) {
                                input.classList.add('is-invalid');
                                const feedback = input.nextElementSibling;
                                if (feedback && feedback.classList.contains('invalid-feedback')) {
                                    feedback.textContent = data.errors[field][0];
                                }
                            }
                        }
                        mostrarError('Por favor corrige los errores en el formulario');
                    } else {
                        mostrarError(data.message || 'Error al crear el documento');
                    }
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                mostrarError('Error al procesar la solicitud');
            });
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        function mostrarExito(mensaje) {
            Swal.fire({
                toast: true,
                icon: 'success',
                title: mensaje,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }

        function mostrarError(mensaje) {
            Swal.fire({
                toast: true,
                icon: 'error',
                title: mensaje,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    </script>
@endpush