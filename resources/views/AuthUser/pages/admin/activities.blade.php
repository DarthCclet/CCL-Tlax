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
        .activity-img-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 8px;
        }
        .categoria-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            color: white;
        }
        .table-activity-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
@endpush

@section('content')
    <section class="pc-container">
        <div class="pc-content">
            @include('AuthUser.components.breadcrumb', [
                'title' => 'Actividades recientes',
                'breadcrumbs' => [
                    ['title' => 'Inicio', 'route' => 'admin-index'],
                    ['title' => 'Tablero', 'route' => 'admin-index'],
                    ['title' => 'Actividades recientes', 'active' => true]
                ]
            ])

            <div class="row">
                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-header">
                            <h5 id="form-title">Registrar nueva actividad</h5>
                            <button type="button" class="btn btn-sm btn-light" id="btn-reset-form" style="display:none;">
                                <i class="ti ti-x"></i> Cancelar
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-primary">
                                <div class="media align-items-center">
                                    <i class="ti ti-info-circle h2 f-w-400 mb-0"></i>
                                    <div class="media-body ms-3">Registra la actividad más reciente aquí.</div>
                                </div>
                            </div>
                            
                            <form id="form-activity" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" id="activity-id" name="activity_id">
                                <input type="hidden" id="method-field" name="_method">
                                
                                <div class="mb-3">
                                    <label class="form-label">Título <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Escribe el título aquí">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Descripción del evento <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Ubicación del evento <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ubicacion" name="ubicacion" placeholder="Ej. Sala de juntas">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Fecha del evento <span class="text-danger">*</span></label>
                                    <input class="form-control" type="date" id="fecha_evento" name="fecha_evento">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Categoría <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select class="form-select" id="categoria_id" name="categoria_id">
                                            <option value="">Seleccionar categoría</option>
                                        </select>
                                        <button class="btn btn-outline-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalCategoria">
                                            <i class="ti ti-plus"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Fotografía</label>
                                    <input class="form-control" type="file" id="fotografia" name="fotografia" accept="image/*">
                                    <div class="invalid-feedback"></div>
                                    <img id="preview-image" class="activity-img-preview" style="display:none;">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">O URL de YouTube del video</label>
                                    <input class="form-control" type="url" id="video_url" name="video_url" placeholder="https://youtube.com/watch?v=...">
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary" id="btn-submit">
                                        <i class="ti ti-device-floppy"></i> Guardar Actividad
                                    </button>
                                    <button type="button" class="btn btn-light" id="btn-cancel" style="display:none;">
                                        Cancelar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header">
                            <h5>Listado de actividades</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="table-activities">
                                    <thead>
                                        <tr>
                                            <th>Imagen</th>
                                            <th>Título</th>
                                            <th>Categoría</th>
                                            <th>Fecha</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="activities-tbody">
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
    </section>

    <div class="modal fade" id="modalCategoria" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal-categoria-title">Nueva categoría</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="form-categoria">
                        @csrf
                        <input type="hidden" id="categoria-id-modal" name="categoria_id">
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nombre-categoria" name="nombre">
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion-categoria" name="descripcion" rows="2"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Color</label>
                            <input type="color" class="form-control form-control-color" id="color-categoria" name="color" value="#3b82f6">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="btn-save-categoria">Guardar</button>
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

    <script>
        let isEditing = false;
        let currentActivityId = null;
        let modalCategoria = null;

        $(document).ready(function() {
            modalCategoria = new bootstrap.Modal(document.getElementById('modalCategoria'));
            
            // Cargar datos iniciales
            loadCategorias();
            loadActividades();

            $('#fotografia').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#preview-image').attr('src', e.target.result).show();
                    }
                    reader.readAsDataURL(file);
                }
            });

            $('#form-activity').on('submit', function(e) {
                e.preventDefault();
                saveActivity();
            });

            $('#btn-save-categoria').on('click', function() {
                saveCategoria();
            });

            $('#btn-reset-form, #btn-cancel').on('click', function() {
                resetForm();
            });
        });

        function loadCategorias() {
            $.ajax({
                url: '{{ route("admin-activities-categories-get-select") }}',
                method: 'GET',
                success: function(response) {
                    let options = '<option value="">Seleccionar categoría</option>';
                    response.forEach(cat => {
                        options += `<option value="${cat.id}" data-color="${cat.color}">${cat.nombre}</option>`;
                    });
                    $('#categoria_id').html(options);
                },
                error: function() {
                    Swal.fire('Error', 'No se pudieron cargar las categorías', 'error');
                }
            });
        }

        function loadActividades() {
            $.ajax({
                url: '{{ route("admin-activities-get-all") }}',
                method: 'GET',
                success: function(response) {
                    renderActividades(response);
                },
                error: function() {
                    $('#activities-tbody').html('<tr><td colspan="6" class="text-center text-danger">Error al cargar actividades</td></tr>');
                }
            });
        }

        function renderActividades(actividades) {
            let html = '';
            
            if (actividades.length === 0) {
                html = '<tr><td colspan="6" class="text-center">No hay actividades registradas</td></tr>';
            } else {
                actividades.forEach(act => {
                    const imgSrc = act.fotografia_url || 'https://via.placeholder.com/60';
                    const statusClass = act.status == 1 ? 'success' : 'secondary';
                    const statusText = act.status == 1 ? 'Activo' : 'Inactivo';
                    
                    html += `
                        <tr>
                            <td><img src="${imgSrc}" class="table-activity-img" alt="${act.titulo}"></td>
                            <td>
                                <strong>${act.titulo}</strong><br>
                                <small class="text-muted">${act.ubicacion}</small>
                            </td>
                            <td><span class="categoria-badge" style="background-color: ${act.categoria.color}">${act.categoria.nombre}</span></td>
                            <td>${act.fecha_evento_formato}</td>
                            <td><span class="badge bg-${statusClass}">${statusText}</span></td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="editActivity(${act.id})" title="Editar">
                                    <i class="ti ti-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="toggleStatus(${act.id})" title="Cambiar estado">
                                    <i class="ti ti-toggle-left"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="deleteActivity(${act.id})" title="Eliminar">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
            }
            
            $('#activities-tbody').html(html);
        }

        function saveActivity() {
            const formData = new FormData($('#form-activity')[0]);
            const url = isEditing ? 
                `{{ url('admin/actividades/update') }}/${currentActivityId}` : 
                '{{ route("admin-activities-store") }}';
            
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: response.message,
                        timer: 2000
                    });
                    resetForm();
                    loadActividades();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(key => {
                            $(`#${key}`).addClass('is-invalid');
                            $(`#${key}`).siblings('.invalid-feedback').text(errors[key][0]);
                        });
                    } else {
                        Swal.fire('Error', 'Ocurrió un error al guardar', 'error');
                    }
                }
            });
        }

        function editActivity(id) {
            $.ajax({
                url: `{{ url('admin/actividades/show') }}/${id}`,
                method: 'GET',
                success: function(response) {
                    isEditing = true;
                    currentActivityId = id;
                    
                    $('#form-title').text('Editar Actividad');
                    $('#btn-submit').html('<i class="ti ti-device-floppy"></i> Actualizar Actividad');
                    $('#btn-reset-form, #btn-cancel').show();
                    
                    $('#activity-id').val(response.id);
                    $('#titulo').val(response.titulo);
                    $('#descripcion').val(response.descripcion);
                    $('#ubicacion').val(response.ubicacion);
                    $('#fecha_evento').val(response.fecha_evento);
                    $('#categoria_id').val(response.categoria_id);
                    $('#video_url').val(response.video_url);
                    
                    if (response.fotografia_url) {
                        $('#preview-image').attr('src', response.fotografia_url).show();
                    }
                    
                    $('html, body').animate({scrollTop: 0}, 500);
                },
                error: function() {
                    Swal.fire('Error', 'No se pudo cargar la actividad', 'error');
                }
            });
        }

        function toggleStatus(id) {
            Swal.fire({
                title: '¿Cambiar estado?',
                text: 'Se cambiará el estado de la actividad',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sí, cambiar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('admin/actividades/toggle-status') }}/${id}`,
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire('¡Actualizado!', response.message, 'success');
                            loadActividades();
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo cambiar el estado', 'error');
                        }
                    });
                }
            });
        }

        function deleteActivity(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('admin/actividades/destroy') }}/${id}`,
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire('¡Eliminado!', response.message, 'success');
                            loadActividades();
                        },
                        error: function() {
                            Swal.fire('Error', 'No se pudo eliminar la actividad', 'error');
                        }
                    });
                }
            });
        }

        function saveCategoria() {
            const formData = $('#form-categoria').serialize();
            
            $.ajax({
                url: '{{ route("admin-activities-categories-store") }}',
                method: 'POST',
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: response.message,
                        timer: 2000
                    });
                    modalCategoria.hide();
                    $('#form-categoria')[0].reset();
                    loadCategorias();
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        let errorMsg = '';
                        Object.values(errors).forEach(err => {
                            errorMsg += err[0] + '\n';
                        });
                        Swal.fire('Error de validación', errorMsg, 'error');
                    } else {
                        Swal.fire('Error', 'No se pudo guardar la categoría', 'error');
                    }
                }
            });
        }

        function resetForm() {
            isEditing = false;
            currentActivityId = null;
            
            $('#form-title').text('Registrar nueva actividad');
            $('#btn-submit').html('<i class="ti ti-device-floppy"></i> Guardar Actividad');
            $('#btn-reset-form, #btn-cancel').hide();
            
            $('#form-activity')[0].reset();
            $('#activity-id').val('');
            $('#preview-image').hide();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }
    </script>
@endpush