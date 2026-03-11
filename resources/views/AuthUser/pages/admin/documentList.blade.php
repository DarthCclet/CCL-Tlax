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
        .spinner-border-sm {
            width: 1.5rem;
            height: 1.5rem;
            border-width: 0.15em;
        }
        .table td:last-child {
                white-space: nowrap !important;
                width: 1%; /* Esto ayuda a que la columna no se estire de más */
      }   
            
            /* Dale un poquito de espacio entre iconos si se ven muy amontonados */
            .list-inline-item {
                margin-right: 5px !important;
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
                    <div class="card table-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center p-4 pb-0">
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-secondary" onclick="resetFilters()">
                                        <i class="ti ti-refresh"></i> Limpiar filtros
                                    </button>
                                </div>
                                @auth
                                    @isset($role)
                                        <a href="{{ route($role . '-documents-new') }}" class="btn btn-primary">
                                            <i class="ti ti-plus f-18"></i> Agregar documento
                                        </a>
                                    @endisset
                                @endauth
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Documento</th>
                                            <th>Categoría</th>
<!--                                            <th class="text-end">Fecha de creación</th>
                                            <th class="text-end">Fecha de modificación</th>. -->
                                            <th>Estatus</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="documentosTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="spinner-border" role="status">
                                                    <span class="visually-hidden">Cargando...</span>
                                                </div>
                                                <p class="mt-2 text-muted">Cargando documentos...</p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ver Detalles -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="mb-0">Detalles del documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="viewModalBody">
                    <div class="text-center py-5">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">Editar documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editForm" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="edit_documento_id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nombre del documento <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="edit_nombre" name="nombre" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Año <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="edit_anio" name="anio" min="1900" max="2100" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" id="edit_descripcion" name="descripcion" rows="3"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Categoría <span class="text-danger">*</span></label>
                                    <select class="form-select" id="edit_categoria_id" name="categoria_id" required>
                                        <option value="">Cargando...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status <span class="text-danger">*</span></label>
                                    <select class="form-select" id="edit_status" name="status" required>
                                        <option value="1">Activo</option>
                                        <option value="0">Inactivo</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Trimestre</label>
                                    <select class="form-select" id="edit_trimestre" name="trimestre">
                                        <option value="">Ninguno</option>
                                        <option value="1">Trimestre 1</option>
                                        <option value="2">Trimestre 2</option>
                                        <option value="3">Trimestre 3</option>
                                        <option value="4">Trimestre 4</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Fecha</label>
                                    <input type="date" class="form-control" id="edit_fecha" name="fecha">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Cambiar archivo (opcional)</label>
                                    <input type="file" class="form-control" id="edit_archivo" name="archivo">
                                    <small class="text-muted">Deja vacío si no deseas cambiar el archivo</small>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label font-weight-bold">
                                        <i class="fab fa-google-drive text-success"></i> Enlace de Google Drive (Respaldo)
                                    </label>
                                    <input type="text" class="form-control" id="edit_drive_link" name="drive_link" 
                                        placeholder="https://drive.google.com/...">
                                    <div class="invalid-feedback"></div>
                                    <small class="text-muted">Si cambias el archivo físico, recuerda actualizar este link si es necesario.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="editSubmitBtn">
                            <span class="btn-text">Guardar cambios</span>
                            <span class="btn-spinner d-none">
                                <span class="spinner-border spinner-border-sm" role="status"></span>
                                Guardando...
                            </span>
                        </button>
                    </div>
                </form>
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
        let categorias = [];
        let viewModalInstance, editModalInstance;

        document.addEventListener('DOMContentLoaded', function() {
            viewModalInstance = new bootstrap.Modal(document.getElementById('viewModal'));
            editModalInstance = new bootstrap.Modal(document.getElementById('editModal'));
            
            cargarCategorias();
            cargarDocumentos();
            
            document.getElementById('editForm').addEventListener('submit', handleEditSubmit);
        });

        function showLoading() {
            document.getElementById('loadingOverlay').classList.add('active');
        }

        function hideLoading() {
            document.getElementById('loadingOverlay').classList.remove('active');
        }

        function cargarCategorias() {
            fetch(`/${userRole}/api/categorias`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        categorias = data.categorias;
                    }
                })
                .catch(error => console.error('Error al cargar categorías:', error));
        }

        function cargarDocumentos() {
            fetch(`/${userRole}/documents`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderDocumentos(data.documentos);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('documentosTableBody').innerHTML = 
                    '<tr><td colspan="6" class="text-center text-danger py-4">Error al cargar documentos</td></tr>';
            });
        }

        function renderDocumentos(documentos) {
            const tbody = document.getElementById('documentosTableBody');
            
            if (documentos.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center py-5">No hay documentos</td></tr>`;
                return;
            }

            tbody.innerHTML = documentos.map(doc => `
                <tr>
                    <td>
                        <h6 class="mb-1">${escapeHtml(doc.nombre)}</h6>
                        <p class="text-muted f-12 mb-0">${escapeHtml(doc.descripcion || 'Sin descripción')}</p>
                        <p class="text-muted f-12 mb-0">${escapeHtml(doc.drive_link || 'Sin Link')}</p>
                    </td>
                    <td>${escapeHtml(doc.categoria_ruta)}</td>
                    <td>
                        <span class="badge bg-light-${doc.status == 1 ? 'success' : 'danger'} f-12">
                            ${doc.status == 1 ? 'Activo' : 'Inactivo'}
                        </span>
                    </td>
                    <td class="text-center">
                        <ul class="list-inline mb-0">
                            ${doc.drive_link ? `
                                <li class="list-inline-item">
                                    <a href="${doc.drive_link}" class="avtar avtar-xs btn-link-success" target="_blank" title="Google Drive">
                                        <i class="fab fa-google-drive f-18"></i>
                                    </a>
                                </li>
                            ` : ''}
                            <li class="list-inline-item">
                                <a href="javascript:void(0)" class="avtar avtar-xs btn-link-secondary" onclick="verDocumento(${doc.id})">
                                    <i class="ti ti-eye f-18"></i>
                                </a>
                            </li>
                            ${doc.permisos.puede_editar ? `
                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Editar">
                                    <a href="javascript:void(0)" class="avtar avtar-xs btn-link-primary"
                                    onclick="editarDocumento(${doc.id})">
                                        <i class="ti ti-edit-circle f-18"></i>
                                    </a>
                                </li>
                            ` : ''}                            
                            <li class="list-inline-item">
                                <a href="/${userRole}/documents/${doc.id}/download" class="avtar avtar-xs btn-link-info" target="_blank">
                                    <i class="ti ti-download f-18"></i>
                                </a>
                            </li>
                            </ul>
                    </td>
                </tr>
            `).join('');
        }

        function verDocumento(id) {
            showLoading();
            document.getElementById('viewModalBody').innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border spinner-border-sm" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            `;
            viewModalInstance.show();

            fetch(`/${userRole}/documents/${id}`)
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        const doc = data.documento;
                        document.getElementById('viewModalBody').innerHTML = `
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="position-relative mb-3">
                                        <span class="badge bg-light-${doc.status == 1 ? 'success' : 'danger'}">
                                            ${doc.status == 1 ? 'Activo' : 'Inactivo'}
                                        </span>
                                    </div>
                                    <h5>${escapeHtml(doc.nombre)}</h5>
                                    <p class="text-muted">${escapeHtml(doc.descripcion || 'Sin descripción')}</p>
                                    <div class="table-responsive">
                                        <table class="table w-auto table-borderless">
                                            <tbody>
                                                <tr>
                                                    <td class="text-muted py-1">Categoría</td>
                                                    <td class="py-1">${escapeHtml(doc.categoria)}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Año</td>
                                                    <td class="py-1">${doc.anio}</td>
                                                </tr>
                                                ${doc.trimestre ? `
                                                <tr>
                                                    <td class="text-muted py-1">Trimestre</td>
                                                    <td class="py-1">${doc.trimestre}</td>
                                                </tr>
                                                ` : ''}
                                                ${doc.fecha ? `
                                                <tr>
                                                    <td class="text-muted py-1">Fecha</td>
                                                    <td class="py-1">${doc.fecha}</td>
                                                </tr>
                                                ` : ''}
                                                <tr>
                                                    <td class="text-muted py-1">Tamaño</td>
                                                    <td class="py-1">${doc.tamanio}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Tipo de archivo</td>
                                                    <td class="py-1">${doc.mime_type}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Subido por</td>
                                                    <td class="py-1">${escapeHtml(doc.usuario)}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Fecha de creación</td>
                                                    <td class="py-1">${doc.created_at}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Última modificación</td>
                                                    <td class="py-1"><h5 class="mb-0">${doc.updated_at}</h5></td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted py-1">Respaldo Cloud</td>
                                                    <td class="py-1">
                                                        ${doc.drive_link ? 
                                                            `<a href="${doc.drive_link}" target="_blank" class="text-success font-weight-bold">
                                                                <i class="fab fa-google-drive"></i> Abrir en Google Drive
                                                            </a>` : 
                                                            '<span class="text-muted">No disponible</span>'
                                                        }
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-3">
                                        <a href="/${userRole}/documents/${doc.id}/download" class="btn btn-primary" target="_blank">
                                            <i class="ti ti-download"></i> Descargar archivo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    hideLoading();
                    mostrarError('Error al cargar los detalles del documento');
                    viewModalInstance.hide();
                });
        }

        function editarDocumento(id) {
            showLoading();
            
            // Limpiar errores previos
            document.querySelectorAll('#editForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('#editForm .invalid-feedback').forEach(el => el.textContent = '');
            
            fetch(`/${userRole}/documents/${id}`)
                .then(response => response.json())
                .then(data => {
                    hideLoading();
                    if (data.success) {
                        const doc = data.documento;
                        
                        const selectCategoria = document.getElementById('edit_categoria_id');
                        selectCategoria.innerHTML = categorias.map(cat => 
                            `<option value="${cat.id}">${cat.nombre}</option>`
                        ).join('');
                        
                        // Llenar formulario
                        document.getElementById('edit_documento_id').value = doc.id;
                        document.getElementById('edit_nombre').value = doc.nombre;
                        document.getElementById('edit_descripcion').value = doc.descripcion || '';
                        document.getElementById('edit_anio').value = doc.anio;
                        document.getElementById('edit_categoria_id').value = doc.categoria_id;
                        document.getElementById('edit_status').value = doc.status;
                        document.getElementById('edit_trimestre').value = doc.trimestre || '';
                        document.getElementById('edit_drive_link').value = doc.drive_link || '';

                        // Convertir fecha de dd/mm/yyyy a yyyy-mm-dd
                        if (doc.fecha) {
                            const [day, month, year] = doc.fecha.split('/');
                            document.getElementById('edit_fecha').value = `${year}-${month}-${day}`;
                        } else {
                            document.getElementById('edit_fecha').value = '';
                        }
                        
                        editModalInstance.show();
                    }
                })
                .catch(error => {
                    hideLoading();
                    mostrarError('Error al cargar los datos del documento');
                });
        }

        function handleEditSubmit(e) {
            e.preventDefault();

            document.querySelectorAll('#editForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
            document.querySelectorAll('#editForm .invalid-feedback').forEach(el => el.textContent = '');
            
            const id = document.getElementById('edit_documento_id').value;
            const formData = new FormData(e.target);
            formData.append('_method', 'POST');
            
            // Deshabilitar botón y mostrar spinner
            const submitBtn = document.getElementById('editSubmitBtn');
            submitBtn.disabled = true;
            submitBtn.querySelector('.btn-text').classList.add('d-none');
            submitBtn.querySelector('.btn-spinner').classList.remove('d-none');
            
            fetch(`/${userRole}/documents/${id}/update`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                submitBtn.disabled = false;
                submitBtn.querySelector('.btn-text').classList.remove('d-none');
                submitBtn.querySelector('.btn-spinner').classList.add('d-none');
                
                if (data.success) {
                    mostrarExito(data.message);
                    editModalInstance.hide();
                    cargarDocumentos();
                } else {
                    if (data.errors) {
                        // Mostrar errores de validación
                        for (let field in data.errors) {
                            const input = document.getElementById('edit_' + field);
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
                        mostrarError(data.message || 'Error al actualizar el documento');
                    }
                }
            })
            .catch(error => {
                submitBtn.disabled = false;
                submitBtn.querySelector('.btn-text').classList.remove('d-none');
                submitBtn.querySelector('.btn-spinner').classList.add('d-none');
                mostrarError('Error al actualizar el documento');
            });
        }

        function eliminarDocumento(id, nombre) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: `¿Deseas eliminar el documento "${nombre}"? Esta acción no se puede deshacer.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#035f26ff',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();

                    fetch(`/${userRole}/documents/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            mostrarExito(data.message);
                            cargarDocumentos();
                        } else {
                            mostrarError(data.message || 'Error al eliminar el documento');
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        mostrarError('Error al eliminar el documento');
                    });
                }
            });
        }

        function resetFilters() {
            cargarDocumentos();
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text ? text.replace(/[&<>"']/g, m => map[m]) : '';
        }

        function mostrarExito(mensaje) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: mensaje,
                confirmButtonColor: '#085833ff',
                confirmButtonText: 'Aceptar'
            });
        }

        function mostrarError(mensaje) {
            Swal.fire({
                icon: 'error',
                title: '¡Error!',
                text: mensaje,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Aceptar'
            });
        }
    </script>
@endpush