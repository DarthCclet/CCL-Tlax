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
        .user-upload {
            position: relative;
            display: inline-block;
        }
        .user-upload img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
        }
        .img-avtar-upload {
            position: absolute;
            bottom: 0;
            right: 0;
            background: #125b4d;
            color: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 12px;
        }
        .skeleton {
            animation: skeleton-loading 1s linear infinite alternate;
        }
        @keyframes skeleton-loading {
            0% {
                background-color: hsl(200, 20%, 80%);
            }
            100% {
                background-color: hsl(200, 20%, 95%);
            }
        }
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .badge-status-active {
            background-color: #28a745 !important;
            color: white !important;
        }
        .badge-status-inactive {
            background-color: #dc3545 !important;
            color: white !important;
        }
        .skeleton {
            background: linear-gradient(
                90deg,
                rgba(18, 91, 77, 0.1) 0%,
                rgba(18, 91, 77, 0.2) 50%,
                rgba(18, 91, 77, 0.1) 100%
            );
            background-size: 200% 100%;
            animation: skeleton-loading 1.5s ease-in-out infinite;
        }
        @keyframes skeleton-loading {
            0% {
                background-position: 200% 0;
            }
            100% {
                background-position: -200% 0;
            }
        }
        .form-control:focus,
        .form-select:focus {
            border-color: #125b4d;
            box-shadow: 0 0 0 0.2rem rgba(18, 91, 77, 0.25);
        }
        .badge {
            padding: 6px 12px;
            font-weight: 500;
            border-radius: 6px;
        }

        /* Mejorar preview de imagen */
        .user-upload {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto;
        }

        .user-upload img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #125b4d;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .user-upload:hover img {
            transform: scale(1.05);
        }

        .img-avtar-upload {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: linear-gradient(135deg, #125b4d 0%, #1a7a66 100%);
            color: white;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .img-avtar-upload:hover {
            background: linear-gradient(135deg, #F1C111 0%, #f0a500 100%);
            transform: scale(1.1);
        }

        .img-avtar-upload i {
            font-size: 16px;
        }

        /* Dropdown mejorado */
        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: none;
            padding: 8px;
        }

        .dropdown-item {
            border-radius: 6px;
            padding: 8px 12px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .dropdown-item i {
            margin-right: 8px;
            width: 16px;
        }
        
        .is-invalid {
            border-color: #dc3545 !important;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }

        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        @media (max-width: 768px) {
            .filter-section .row {
                gap: 15px;
            }

            .user-upload {
                width: 80px;
                height: 80px;
            }

            .card {
                margin-bottom: 15px;
            }
        }

        /* SweetAlert personalizado */
        .swal2-popup {
            border-radius: 12px !important;
        }

        .swal2-confirm {
            border-radius: 8px !important;
        }

        /* Estado de carga */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        /* Mejorar imagen en card */
        .card-header img {
            transition: transform 0.3s ease;
        }

        .card:hover .card-header img {
                            transform: scale(1.1);
                        }
                        .modal-dialog-scrollable .modal-body {
            max-height: calc(100vh - 200px);
            overflow-y: auto;
        }

        /* Scroll personalizado */
        .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #125b4d;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #0d4237;
        }
    </style>
@endpush

@section('content')
<div class="pc-container">
    <div class="pc-content">
        @include('AuthUser.components.breadcrumb', [
            'title' => 'Usuarios',
            'breadcrumbs' => [
                ['title' => 'Inicio', 'route' => 'admin-index'],
                ['title' => 'Tablero', 'route' => 'admin-index'],
                ['title' => 'Usuarios', 'active' => true]
            ]
        ])
        <div class="row">
            <div class="col-12">
                <div class="filter-section">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="form-label">Buscar</label>
                                <input type="text" id="searchInput" class="form-control" placeholder="Nombre, email o usuario...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label class="form-label">Rol</label>
                                <select id="filterRole" class="form-select">
                                    <option value="">Todos los roles</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label class="form-label">Estado</label>
                                <select id="filterStatus" class="form-select">
                                    <option value="">Todos</option>
                                    <option value="1">Activos</option>
                                    <option value="0">Inactivos</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label class="form-label">Fecha</label>
                                <select id="filterDate" class="form-select">
                                    <option value="">Todas</option>
                                    <option value="today">Hoy</option>
                                    <option value="week">Esta semana</option>
                                    <option value="month">Este mes</option>
                                    <option value="year">Este año</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-0">
                                <label class="form-label">&nbsp;</label>
                                <button type="button" id="btnClearFilters" class="btn btn-outline-secondary w-100">
                                    <i class="ti ti-refresh"></i> Limpiar
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card table-card" style="background: transparent; box-shadow: none; border: none;">
                    <div class="card-body">
                        <div class="text-end pb-0">
                            <button type="button" class="btn btn-primary d-inline-flex align-item-center" onclick="openCreateModal()">
                                <i class="ti ti-plus f-18"></i> Nuevo usuario
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row" id="usersContainer">
        </div>
    </div>
</div>

<div class="modal fade" id="userViewModal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex w-100 align-items-center">
                    <div class="flex-shrink-0">
                        <img id="viewUserImage" src="" alt="user-image" class="wid-50 rounded-circle">
                    </div>
                    <div class="flex-grow-1 mx-3">
                        <h6 class="mb-1" id="viewUserName"></h6>
                        <p class="text-muted text-sm mb-0" id="viewUserRole"></p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-8">
                        <div class="card">
                            <div class="card-header">
                                <h5>Información Personal</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item px-0 pt-0">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Nombre Completo</p>
                                                <h6 class="mb-0" id="viewUserFullName"></h6>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Nombre de Usuario</p>
                                                <h6 class="mb-0" id="viewUserNick"></h6>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item px-0">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Correo Electrónico</p>
                                                <h6 class="mb-0" id="viewUserEmail"></h6>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Estado</p>
                                                <h6 class="mb-0" id="viewUserStatus"></h6>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item px-0 pb-0">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Fecha de Registro</p>
                                                <h6 class="mb-0" id="viewUserCreated"></h6>
                                            </div>
                                            <div class="col-md-6">
                                                <p class="mb-1 text-muted">Última Actualización</p>
                                                <h6 class="mb-0" id="viewUserUpdated"></h6>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card">
                            <div class="card-body">
                                <p class="mb-1 text-muted">Rol Asignado</p>
                                <h6 class="mb-4" id="viewUserRoleName"></h6>
                                <p class="mb-1 text-muted">Documentos Asociados</p>
                                <h6 class="mb-4" id="viewUserDocs"></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-link-danger" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userFormModal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="border: 2px solid #125B4D;">
            <form id="userForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="userId" name="user_id">
                <input type="hidden" id="formMethod" value="create">
                
                <div class="modal-header">
                    <h5 class="mb-0" id="modalTitle">Crear Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-12 text-center mb-3">
                            <div class="user-upload mx-auto" style="width: 100px;">
                                <img id="previewImage" src="{{ asset('resources/admin/images/user/default-avatar.jpg') }}" alt="img" class="img-fluid">
                                <label for="imagen" class="img-avtar-upload">
                                    <i class="ti ti-camera"></i>
                                </label>
                                <input type="file" id="imagen" name="imagen" class="d-none" accept="image/*">
                            </div>
                            <small class="text-muted d-block mt-2">Máximo 2MB (JPG, PNG, GIF)</small>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nombre Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Juan Pérez">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nombre de Usuario <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nick" name="nick" placeholder="juanperez">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Correo Electrónico <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@correo.com">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Contraseña <span class="text-danger" id="passwordRequired">*</span></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="Mínimo 8 caracteres">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Confirmar Contraseña <span class="text-danger" id="passwordConfirmRequired">*</span></label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Repetir contraseña">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Rol <span class="text-danger">*</span></label>
                                <select class="form-select" id="role_id" name="role_id">
                                    <option value="">Seleccionar rol</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->nombre }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Estado <span class="text-danger">*</span></label>
                                <select class="form-select" id="status" name="status">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer justify-content-between">
                    <button type="button" id="btnDelete" class="btn btn-danger" style="display: none;">
                        <i class="ti ti-trash"></i> Eliminar
                    </button>
                    <div class="flex-grow-1 text-end">
                        <button type="button" class="btn btn-link-danger" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="ti ti-device-floppy"></i> Guardar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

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

        let currentEditId = null;
        let searchTimeout = null;

        $(document).ready(function() {
            loadUsers();
            
            $('#searchInput').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    loadUsers();
                }, 500);
            });
            
            $('#filterRole, #filterStatus, #filterDate').on('change', function() {
                loadUsers();
            });
            
            $('#btnClearFilters').on('click', function() {
                $('#searchInput').val('');
                $('#filterRole').val('');
                $('#filterStatus').val('');
                $('#filterDate').val('');
                loadUsers();
            });
            
            $('#imagen').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 2048000) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Archivo muy grande',
                            text: 'La imagen no debe pesar más de 2MB',
                            confirmButtonColor: '#125b4d'
                        });
                        $(this).val('');
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewImage').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            $('#userForm').on('submit', function(e) {
                e.preventDefault();
                saveUser();
            });
            
            $('#btnDelete').on('click', function() {
                deleteUser(currentEditId);
            });
        });

        function loadUsers() {
            const searchValue = $('#searchInput').val();
            const roleValue = $('#filterRole').val();
            const statusValue = $('#filterStatus').val();
            const dateValue = $('#filterDate').val();
            
            $.ajax({
                url: '{{ route("admin-users-get-all") }}',
                type: 'GET',
                data: {
                    search: searchValue,
                    role_id: roleValue,
                    status: statusValue,
                    date_filter: dateValue
                },
                beforeSend: function() {
                    $('#usersContainer').html(getSkeletonCards(6));
                },
                success: function(response) {
                    if (response.success) {
                        renderUsers(response.data);
                    } else {
                        showError('Error al cargar usuarios');
                    }
                },
                error: function(xhr) {
                    showError('Error al cargar usuarios');
                    console.error(xhr);
                }
            });
        }

        function renderUsers(users) {
            const container = $('#usersContainer');
            container.empty();
            
            if (users.length === 0) {
                container.html(`
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="ti ti-user-off" style="font-size: 48px; color: #ccc;"></i>
                                <h5 class="mt-3">No se encontraron usuarios</h5>
                                <p class="text-muted">Intenta con otros filtros de búsqueda</p>
                            </div>
                        </div>
                    </div>
                `);
                return;
            }
            
            users.forEach(user => {
                const statusBadge = user.status == 1 
                    ? '<span class="badge badge-status-active">Activo</span>' 
                    : '<span class="badge badge-status-inactive">Inactivo</span>';
                
                const card = `
                    <div class="col-md-6 col-xl-4">
                        <div class="card" style="border: 2px solid #125b4d; transition: all 0.3s ease;"
                            onmouseover="this.style.border='2px solid #F1C111'; this.style.boxShadow='0 4px 15px rgba(241, 193, 17, 0.3)';"
                            onmouseout="this.style.border='2px solid #125b4d'; this.style.boxShadow='none';">
                            <div class="card-header">
                                <div class="d-flex">
                                    <div class="flex-shrink-0">
                                        <img src="${user.imagen}" alt="user-image" class="wid-40 rounded-circle" 
                                             onerror="this.src='{{ asset('resources/admin/images/user/default-avatar.jpg') }}'">
                                    </div>
                                    <div class="flex-grow-1 mx-3">
                                        <h6 class="mb-1">${user.nick}</h6>
                                        <p class="text-muted text-sm mb-0">${user.role_name}</p>
                                    </div>
                                    <div class="dropdown">
                                        <a class="avtar avtar-s btn-link-secondary dropdown-toggle arrow-none" href="#"
                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="ti ti-dots-vertical f-18"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#" onclick="openEditModal(${user.id})">
                                                <i class="ti ti-edit"></i> Editar
                                            </a>
                                            <a class="dropdown-item" href="#" onclick="toggleUserStatus(${user.id}, ${user.status})">
                                                <i class="ti ti-toggle-${user.status == 1 ? 'left' : 'right'}"></i> 
                                                ${user.status == 1 ? 'Desactivar' : 'Activar'}
                                            </a>
                                            <a class="dropdown-item text-danger" href="#" onclick="deleteUser(${user.id})">
                                                <i class="ti ti-trash"></i> Eliminar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-sm-12">
                                        <div class="d-inline-flex align-items-center justify-content-start w-100">
                                            <i class="ti ti-user"></i>
                                            <p class="mb-0 ms-2 text-truncate">${user.name}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="d-inline-flex align-items-center justify-content-start w-100">
                                            <i class="ti ti-mail"></i>
                                            <p class="mb-0 ms-2 text-truncate">${user.email}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="d-inline-flex align-items-center justify-content-start w-100">
                                            <i class="ti ti-files"></i>
                                            <p class="mb-0 ms-2 text-truncate">${user.documentos_count} documentos</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    ${statusBadge}
                                    <span class="badge bg-light-secondary border border-secondary bg-transparent f-14 ms-1">${user.role_name}</span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="d-flex align-items-center justify-content-between">
                                    <p class="mb-0 text-muted">${user.updated_at}</p>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewUser(${user.id})">
                                        <i class="ti ti-eye"></i> Ver
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.append(card);
            });
        }

        function getSkeletonCards(count) {
            let html = '';
            for (let i = 0; i < count; i++) {
                html += `
                    <div class="col-md-6 col-xl-4">
                        <div class="card">
                            <div class="card-body">
                                <div class="skeleton" style="height: 60px; border-radius: 8px; margin-bottom: 10px;"></div>
                                <div class="skeleton" style="height: 20px; border-radius: 4px; margin-bottom: 8px;"></div>
                                <div class="skeleton" style="height: 20px; border-radius: 4px; width: 70%;"></div>
                            </div>
                        </div>
                    </div>
                `;
            }
            return html;
        }

        function openCreateModal() {
            currentEditId = null;
            $('#formMethod').val('create');
            $('#userId').val('');
            $('#modalTitle').text('Crear Usuario');
            $('#userForm')[0].reset();
            $('#previewImage').attr('src', '{{ asset("resources/admin/images/user/default-avatar.jpg") }}');
            $('#btnDelete').hide();
            $('#passwordRequired, #passwordConfirmRequired').show();
            $('#password, #password_confirmation').prop('required', true);
            clearValidationErrors();
            $('#userFormModal').modal('show');
        }

        function openEditModal(id) {
            currentEditId = id;
            $('#formMethod').val('edit');
            $('#modalTitle').text('Editar Usuario');
            $('#btnDelete').show();
            $('#passwordRequired, #passwordConfirmRequired').hide();
            $('#password, #password_confirmation').prop('required', false);
            clearValidationErrors();
            
            $.ajax({
                url: `{{ url('admin/users/show') }}/${id}`,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        const user = response.data;
                        $('#userId').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#nick').val(user.nick);
                        $('#role_id').val(user.role_id);
                        $('#status').val(user.status);
                        $('#previewImage').attr('src', user.imagen);
                        $('#userFormModal').modal('show');
                    }
                },
                error: function(xhr) {
                    showError('Error al cargar datos del usuario');
                }
            });
        }

        function viewUser(id) {
            $.ajax({
                url: `{{ url('admin/users/show') }}/${id}`,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        const user = response.data;
                        $('#viewUserImage').attr('src', user.imagen);
                        $('#viewUserName').text(user.nick);
                        $('#viewUserRole').text(user.role_name);
                        $('#viewUserFullName').text(user.name);
                        $('#viewUserNick').text(user.nick);
                        $('#viewUserEmail').text(user.email);
                        $('#viewUserStatus').html(user.status == 1 
                            ? '<span class="badge badge-status-active">Activo</span>' 
                            : '<span class="badge badge-status-inactive">Inactivo</span>');
                        $('#viewUserCreated').text(user.created_at);
                        $('#viewUserUpdated').text(user.updated_at);
                        $('#viewUserRoleName').text(user.role_name);
                        $('#viewUserDocs').text(user.documentos_count + ' documentos');
                        $('#userViewModal').modal('show');
                    }
                },
                error: function(xhr) {
                    showError('Error al cargar datos del usuario');
                }
            });
        }

        function saveUser() {
            const formData = new FormData($('#userForm')[0]);
            const method = $('#formMethod').val();
            const userId = $('#userId').val();
            
            let url = method === 'create' 
                ? '{{ route("admin-users-store") }}' 
                : `{{ url('admin/users/update') }}/${userId}`;
            
            if (method === 'edit') {
                formData.append('_method', 'POST');
            }
            
            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#btnSubmit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Guardando...');
                    clearValidationErrors();
                },
                success: function(response) {
                    if (response.success) {
                        $('#userFormModal').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: response.message,
                            confirmButtonColor: '#125b4d',
                            timer: 2000
                        });
                        loadUsers();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        displayValidationErrors(xhr.responseJSON.errors);
                    } else {
                        showError(xhr.responseJSON?.message || 'Error al guardar el usuario');
                    }
                },
                complete: function() {
                    $('#btnSubmit').prop('disabled', false).html('<i class="ti ti-device-floppy"></i> Guardar');
                }
            });
        }

        function toggleUserStatus(id, currentStatus) {
            const newStatus = currentStatus == 1 ? 0 : 1;
            const action = newStatus == 1 ? 'activar' : 'desactivar';
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: `¿Deseas ${action} este usuario?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#125b4d',
                cancelButtonColor: '#d33',
                confirmButtonText: `Sí, ${action}`,
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('admin/users/toggle-status') }}/${id}`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'PATCH'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Actualizado!',
                                    text: response.message,
                                    confirmButtonColor: '#125b4d',
                                    timer: 2000
                                });
                                loadUsers();
                            }
                        },
                        error: function(xhr) {
                            showError('Error al cambiar el estado');
                        }
                    });
                }
            });
        }

        function deleteUser(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede revertir. Se eliminará el usuario y su imagen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#125b4d',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `{{ url('admin/users/destroy') }}/${id}`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'DELETE'
                        },
                        success: function(response) {
                            if (response.success) {
                                $('#userFormModal').modal('hide');
                                Swal.fire({
                                    icon: 'success',
                                    title: '¡Eliminado!',
                                    text: response.message,
                                    confirmButtonColor: '#125b4d',
                                    timer: 2000
                                });
                                loadUsers();
                            }
                        },
                        error: function(xhr) {
                            showError('Error al eliminar el usuario');
                        }
                    });
                }
            });
        }

        function displayValidationErrors(errors) {
            $.each(errors, function(field, messages) {
                const input = $(`#${field}`);
                input.addClass('is-invalid');
                input.siblings('.invalid-feedback').text(messages[0]);
            });
        }

        function clearValidationErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').text('');
        }

        function showError(message) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonColor: '#125b4d'
            });
        }
    </script>
@endpush