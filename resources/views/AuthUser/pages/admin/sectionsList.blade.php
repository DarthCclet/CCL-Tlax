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
        .swal2-container {
            z-index: 9999 !important;
        }
        
        .swal2-container.swal2-backdrop-show {
            z-index: 9998 !important;
        }
    </style>
@endpush

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            @include('AuthUser.components.breadcrumb', [
                'title' => 'Secciones',
                'breadcrumbs' => [
                    ['title' => 'Inicio', 'route' => 'admin-index'],
                    ['title' => 'Tablero', 'route' => 'admin-index'],
                    ['title' => 'Secciones', 'active' => true]
                ]
            ])
            
            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <div class="text-end p-4 pb-sm-2">
                                <button class="btn btn-primary d-inline-flex align-item-center" onclick="openCreateModal()">
                                    <i class="ti ti-plus f-18 me-2"></i> Agregar nueva sección
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover" id="tableSections">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre de sección</th>
                                            <th>Tipo</th>
                                            <th>Ruta</th>
                                            <th>Status</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="sectionsTableBody">
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Cargando...</span>
                                                </div>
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
    <div class="modal fade" id="modalView" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="mb-0">Detalles de la sección</h5>
                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                        <i class="ti ti-x f-20"></i>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="position-absolute end-0 top-0 p-3">
                                        <span class="badge bg-primary" id="viewTipo"></span>
                                    </div>
                                    <div class="text-center mt-3">
                                        <div class="chat-avtar d-inline-flex mx-auto"></div>
                                        <h5 class="mb-0" id="viewNombre"></h5>
                                        <p class="text-muted text-sm" id="viewRuta"></p>
                                        <hr class="my-3 border border-secondary-subtle">
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <h5 class="mb-0" id="viewDocumentos">0</h5>
                                                <small class="text-muted">Documentos</small>
                                            </div>
                                            <div class="col-6 border border-top-0 border-bottom-0">
                                                <h5 class="mb-0" id="viewSubsecciones">0</h5>
                                                <small class="text-muted">Subsecciones</small>
                                            </div>
                                        </div>
                                        <hr class="my-3 border border-secondary-subtle">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Detalles de la sección</h5>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0 pt-0">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted">Nombre de la sección</p>
                                                    <h6 class="mb-0" id="viewNombreDetalle"></h6>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted">Fecha de registro</p>
                                                    <h6 class="mb-0" id="viewCreated"></h6>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item px-0">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted">Última actualización</p>
                                                    <h6 class="mb-0" id="viewUpdated"></h6>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-1 text-muted">Categoría padre</p>
                                                    <h6 class="mb-0" id="viewParent"></h6>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="list-group-item px-0 pb-0">
                                            <p class="mb-1 text-muted">Descripción</p>
                                            <h6 class="mb-0" id="viewDescripcion"></h6>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear/Editar -->
    <div class="modal fade" id="modalForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0" id="modalTitle">Agregar nueva sección</h5>
                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                        <i class="ti ti-x f-20"></i>
                    </a>
                </div>
                <form id="formSection">
                    <input type="hidden" id="sectionId" name="id">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="form-group mb-3">
                                    <label class="form-label">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ej: Transparencia" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Selecciona una categoría padre (si corresponde)</label>
                                    <select class="form-select" id="parent_id" name="parent_id">
                                        <option value="">-- Ninguna (será categoría raíz) --</option>
                                    </select>
                                    <small class="text-muted">Si seleccionas una categoría, esta nueva será una subsección</small>
                                </div>
                                <div class="form-group mb-3">
                                    <label class="form-label">Descripción</label>
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Ingresa una descripción"></textarea>
                                </div>
                                <div class="form-check form-switch d-flex align-items-center justify-content-between p-0">
                                    <label class="form-check-label h5 pe-3 mb-0" for="status">
                                        Activar sección
                                        <span class="text-muted w-75 d-block text-sm f-w-400 mt-2">Esto hará que sea visible para los usuarios</span>
                                    </label>
                                    <input class="form-check-input h4 m-0 position-relative flex-shrink-0" type="checkbox" id="status" name="status" checked>
                                </div>
                                <hr class="my-3 border border-secondary-subtle">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <div id="deleteButtonContainer" style="display: none;">
                            <button type="button" class="btn btn-link-danger" onclick="deleteSection()">
                                <i class="ti ti-trash f-18 me-1"></i> Eliminar
                            </button>
                        </div>
                        <div class="flex-grow-1 text-end">
                            <button type="button" class="btn btn-link-danger btn-pc-default" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm me-1 d-none" id="btnSpinner"></span>
                                Guardar
                            </button>
                        </div>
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
    </script>

    <script>
        let modalForm, modalView;
        let isEditing = false;
        let currentId = null;

        document.addEventListener('DOMContentLoaded', function() {
            modalForm = new bootstrap.Modal(document.getElementById('modalForm'));
            modalView = new bootstrap.Modal(document.getElementById('modalView'));
            
            loadSections();
            loadParentSelect();
            
            document.getElementById('formSection').addEventListener('submit', handleSubmit);
        });

        function loadSections() {
            fetch('{{ route("admin-sections-get-all") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        renderSections(data.data);
                    } else {
                        showError('Error al cargar las secciones');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Error de conexión');
                });
        }

        function renderSections(sections) {
            const tbody = document.getElementById('sectionsTableBody');
            
            if (sections.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No hay secciones registradas</td></tr>';
                return;
            }

            tbody.innerHTML = sections.map(section => `
                <tr>
                    <td>${section.id}</td>
                    <td>
                        <div class="row">
                            <div class="col">
                                <h6 class="mb-0">${section.nombre}</h6>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge ${section.tipo === 'Principal' ? 'bg-primary' : 'bg-info'}">${section.tipo}</span></td>
                    <td><small class="text-muted">${section.ruta}</small></td>
                    <td>
                        <span class="badge ${section.status === 1 ? 'bg-light-success' : 'bg-light-danger'} rounded-pill f-12">
                            ${section.status === 1 ? 'Activa' : 'Inactiva'}
                        </span>
                    </td>
                    <td class="text-center">
                        <ul class="list-inline me-auto mb-0">
                            <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Ver">
                                <a href="javascript:void(0)" onclick="viewSection(${section.id})" class="avtar avtar-xs btn-link-secondary btn-pc-default">
                                    <i class="ti ti-eye f-18"></i>
                                </a>
                            </li>
                            <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Editar">
                                <a href="javascript:void(0)" onclick="editSection(${section.id})" class="avtar avtar-xs btn-link-success btn-pc-default">
                                    <i class="ti ti-edit-circle f-18"></i>
                                </a>
                            </li>
                            <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Eliminar">
                                <a href="javascript:void(0)" onclick="confirmDelete(${section.id}, '${section.nombre}')" class="avtar avtar-xs btn-link-danger btn-pc-default">
                                    <i class="ti ti-trash f-18"></i>
                                </a>
                            </li>
                        </ul>
                    </td>
                </tr>
            `).join('');
        }

        function loadParentSelect() {
            fetch('{{ route("admin-sections-get-select") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const select = document.getElementById('parent_id');
                        select.innerHTML = '<option value="">-- Ninguna (será categoría raíz) --</option>';
                        
                        data.data.forEach(cat => {
                            const indent = '—'.repeat(cat.nivel);
                            select.innerHTML += `<option value="${cat.id}">${indent} ${cat.nombre}</option>`;
                        });
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        function openCreateModal() {
            isEditing = false;
            currentId = null;
            document.getElementById('modalTitle').textContent = 'Agregar nueva sección';
            document.getElementById('formSection').reset();
            document.getElementById('sectionId').value = '';
            document.getElementById('status').checked = true;
            document.getElementById('deleteButtonContainer').style.display = 'none';
            
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            loadParentSelect();
            modalForm.show();
        }

        // Ver detalles de una sección
        function viewSection(id) {
            fetch(`{{ url('admin/sections/show') }}/${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const section = data.data;
                        document.getElementById('viewNombre').textContent = section.nombre;
                        document.getElementById('viewNombreDetalle').textContent = section.nombre;
                        document.getElementById('viewTipo').textContent = section.tipo;
                        document.getElementById('viewRuta').textContent = section.ruta;
                        document.getElementById('viewDocumentos').textContent = section.total_documentos;
                        document.getElementById('viewSubsecciones').textContent = section.total_subsecciones;
                        document.getElementById('viewCreated').textContent = section.created_at;
                        document.getElementById('viewUpdated').textContent = section.updated_at;
                        document.getElementById('viewParent').textContent = section.parent_nombre || 'Ninguna (es raíz)';
                        document.getElementById('viewDescripcion').textContent = section.descripcion || 'Sin descripción';
                        
                        modalView.show();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Error al cargar los detalles');
                });
        }

        function editSection(id) {
            isEditing = true;
            currentId = id;
            
            fetch(`{{ url('admin/sections/show') }}/${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const section = data.data;
                        document.getElementById('modalTitle').textContent = 'Editar sección';
                        document.getElementById('sectionId').value = section.id;
                        document.getElementById('nombre').value = section.nombre;
                        document.getElementById('descripcion').value = section.descripcion || '';
                        document.getElementById('status').checked = section.status === 1;
                        document.getElementById('deleteButtonContainer').style.display = 'block';
                        
                        loadParentSelect();
                        setTimeout(() => {
                            document.getElementById('parent_id').value = section.parent_id || '';
                        }, 100);
                        
                        modalForm.show();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Error al cargar la sección');
                });
        }

        // Manejar submit del formulario
        function handleSubmit(e) {
            e.preventDefault();
            
            const formData = {
                nombre: document.getElementById('nombre').value,
                descripcion: document.getElementById('descripcion').value,
                parent_id: document.getElementById('parent_id').value || null,
                status: document.getElementById('status').checked
            };

            const url = isEditing 
                ? `{{ url('admin/sections/update') }}/${currentId}`
                : '{{ route("admin-sections-store") }}';
            
            const method = isEditing ? 'PUT' : 'POST';

            // Mostrar spinner
            document.getElementById('btnSpinner').classList.remove('d-none');
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(formData)
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('btnSpinner').classList.add('d-none');
                
                if (data.success) {
                    modalForm.hide();
                    loadSections();
                    loadParentSelect();
                    showSuccess(data.message);
                } else {
                    if (data.errors) {
                        showValidationErrors(data.errors);
                    } else {
                        showError(data.message);
                    }
                }
            })
            .catch(error => {
                document.getElementById('btnSpinner').classList.add('d-none');
                console.error('Error:', error);
                showError('Error al guardar la sección');
            });
        }

        // Confirmar eliminación
        function confirmDelete(id, nombre) {
            Swal.fire({
                title: '¿Estás seguro?',
                html: `Se eliminará la sección <strong>${nombre}</strong> y todas sus subsecciones y documentos asociados.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    deleteSection(id);
                }
            });
        }

        function deleteSection() {
            if (!currentId) return;
            
            const nombre = document.getElementById('nombre').value;
            
            Swal.fire({
                title: '¿Estás seguro?',
                html: `Se eliminará la sección <strong>${nombre}</strong> y todas sus subsecciones y documentos asociados.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    executeDelete(currentId);
                }
            });
        }

        // Ejecutar eliminación
        function executeDelete(id) {
            fetch(`{{ url('admin/sections/destroy') }}/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    modalForm.hide();
                    loadSections();
                    loadParentSelect();
                    showSuccess(data.message);
                } else {
                    showError(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showError('Error al eliminar la sección');
            });
        }

        // Mostrar errores de validación
        function showValidationErrors(errors) {
            // Limpiar errores previos
            document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            
            // Mostrar nuevos errores
            Object.keys(errors).forEach(field => {
                const input = document.getElementById(field);
                if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.nextElementSibling;
                    if (feedback && feedback.classList.contains('invalid-feedback')) {
                        feedback.textContent = errors[field][0];
                    }
                }
            });
        }

        // Alertas con SweetAlert2
        function showSuccess(message) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: message,
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonText: 'Entendido'
            });
        }
    </script>
@endpush