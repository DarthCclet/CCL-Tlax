@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">
@endpush

@section('content')
    <div class="pc-container">
        <div class="pc-content">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card table-card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="tablaRoles">
                                    <thead>
                                        <tr>
                                            <th>Nombre</th>
                                            <th>Creado en</th>
                                            <th>Última actualización</th>
                                            <th>No. Usuarios</th>
                                            <th>No. Categorías</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rolesTableBody">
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
    <div class="modal fade" id="modalVerRol" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="mb-0">Detalles del Rol</h5>
                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                        <i class="ti ti-x f-20"></i>
                    </a>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Información General</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">Nombre del Rol</p>
                                            <h6 class="mb-3" id="verNombre">-</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">Fecha de Creación</p>
                                            <h6 class="mb-3" id="verCreatedAt">-</h6>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-1 text-muted">Última Actualización</p>
                                            <h6 class="mb-3" id="verUpdatedAt">-</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <h5>Permisos por Categoría</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Categoría</th>
                                                    <th class="text-center">Ver</th>
                                                    <th class="text-center">Crear</th>
                                                    <th class="text-center">Editar</th>
                                                    <th class="text-center">Eliminar</th>
                                                </tr>
                                            </thead>
                                            <tbody id="verPermisosBody">
                                                <tr>
                                                    <td colspan="5" class="text-center">Sin permisos asignados</td>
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
        </div>
    </div>

    <!-- Modal Editar Permisos -->
    <div class="modal fade" id="modalEditarRol" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="mb-0">Editar Permisos del Rol: <span id="editNombreRol" class="text-primary"></span></h5>
                    <a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
                        <i class="ti ti-x f-20"></i>
                    </a>
                </div>
                <form id="formEditarRol">
                    <input type="hidden" id="roleId" name="roleId">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Permisos por Categoría</h5>
                                        <div>
                                            <button type="button" class="btn btn-sm btn-outline-primary"
                                                id="btnSeleccionarTodos">
                                                <i class="ti ti-check-box me-1"></i> Seleccionar Todos
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                id="btnDeseleccionarTodos">
                                                <i class="ti ti-square me-1"></i> Deseleccionar Todos
                                            </button>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>Categoría</th>
                                                        <th class="text-center">
                                                            Ver
                                                            <br>
                                                            <input type="checkbox" class="form-check-input"
                                                                id="checkAllVer">
                                                        </th>
                                                        <th class="text-center">
                                                            Crear
                                                            <br>
                                                            <input type="checkbox" class="form-check-input"
                                                                id="checkAllCrear">
                                                        </th>
                                                        <th class="text-center">
                                                            Editar
                                                            <br>
                                                            <input type="checkbox" class="form-check-input"
                                                                id="checkAllEditar">
                                                        </th>
                                                        <th class="text-center">
                                                            Eliminar
                                                            <br>
                                                            <input type="checkbox" class="form-check-input"
                                                                id="checkAllEliminar">
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody id="permisosTableBody">
                                                    <tr>
                                                        <td colspan="5" class="text-center">
                                                            <div class="spinner-border spinner-border-sm text-primary"
                                                                role="status">
                                                                <span class="visually-hidden">Cargando categorías...</span>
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
                    <div class="modal-footer justify-content-end">
                        <button type="button" class="btn btn-link-danger btn-pc-default"
                            data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnGuardarPermisos">
                            <i class="ti ti-device-floppy me-1"></i> Guardar Permisos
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        layout_change('light');
        change_box_container('false');
        layout_rtl_change('false');
        preset_change("preset-1");
        font_change("Public-Sans");

        // Configuración global
        const ROUTES = {
            getRoles: "{{ route('admin-roles-get-all') }}",
            showRole: "{{ route('admin-roles-show', ':id') }}",
            updateRole: "{{ route('admin-roles-update', ':id') }}",
            getCategorias: "{{ route('admin-roles-categorias') }}"
        };

        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Variables globales
        let modalVerRol, modalEditarRol;
        let categorias = [];

        // Inicialización
        document.addEventListener('DOMContentLoaded', function () {
            modalVerRol = new bootstrap.Modal(document.getElementById('modalVerRol'));
            modalEditarRol = new bootstrap.Modal(document.getElementById('modalEditarRol'));

            cargarRoles();
            cargarCategorias();
            initEventListeners();
        });

        // Event Listeners
        function initEventListeners() {
            document.getElementById('formEditarRol').addEventListener('submit', guardarPermisos);
            document.getElementById('btnSeleccionarTodos').addEventListener('click', seleccionarTodos);
            document.getElementById('btnDeseleccionarTodos').addEventListener('click', deseleccionarTodos);

            // Checkboxes de selección masiva
            document.getElementById('checkAllVer').addEventListener('change', function () {
                toggleAllCheckboxes('ver', this.checked);
            });
            document.getElementById('checkAllCrear').addEventListener('change', function () {
                toggleAllCheckboxes('crear', this.checked);
            });
            document.getElementById('checkAllEditar').addEventListener('change', function () {
                toggleAllCheckboxes('editar', this.checked);
            });
            document.getElementById('checkAllEliminar').addEventListener('change', function () {
                toggleAllCheckboxes('eliminar', this.checked);
            });
        }

        // Cargar roles
        async function cargarRoles() {
            try {
                const response = await fetch(ROUTES.getRoles, {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    renderRoles(data.data);
                } else {
                    mostrarError('Error al cargar roles');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarError('Error de conexión');
            }
        }

        // Renderizar tabla de roles
        function renderRoles(roles) {
            const tbody = document.getElementById('rolesTableBody');

            if (roles.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center">No hay roles registrados</td></tr>';
                return;
            }

            tbody.innerHTML = roles.map(role => `
                    <tr>
                        <td>
                            <h6 class="mb-0">${role.nombre}</h6>
                        </td>
                        <td>${role.created_at}</td>
                        <td>${role.updated_at}</td>
                        <td><span class="badge bg-primary">${role.users_count}</span></td>
                        <td><span class="badge bg-info">${role.categorias_count}</span></td>
                        <td class="text-center">
                            <ul class="list-inline me-auto mb-0">
                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Ver">
                                    <a href="#" class="avtar avtar-xs btn-link-secondary btn-pc-default" onclick="verRol(${role.id}); return false;">
                                        <i class="ti ti-eye f-18"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="Editar Permisos">
                                    <a href="#" class="avtar avtar-xs btn-link-success btn-pc-default" onclick="editarRol(${role.id}); return false;">
                                        <i class="ti ti-edit-circle f-18"></i>
                                    </a>
                                </li>
                            </ul>
                        </td>
                    </tr>
                `).join('');
        }

        // Cargar categorías
        async function cargarCategorias() {
            try {
                const response = await fetch(ROUTES.getCategorias, {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    categorias = data.data;
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        // Renderizar categorías en el formulario
        function renderCategoriasForm(permisos = []) {
            const tbody = document.getElementById('permisosTableBody');

            if (categorias.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No hay categorías disponibles</td></tr>';
                return;
            }

            tbody.innerHTML = categorias.map(cat => {
                const permiso = permisos.find(p => p.categoria_id === cat.id) || {
                    puede_ver: false,
                    puede_crear: false,
                    puede_editar: false,
                    puede_eliminar: false
                };

                return `
                        <tr>
                            <td>${cat.nombre}</td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-ver" 
                                    data-categoria-id="${cat.id}" 
                                    data-permiso="ver" 
                                    ${permiso.puede_ver ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-crear" 
                                    data-categoria-id="${cat.id}" 
                                    data-permiso="crear" 
                                    ${permiso.puede_crear ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-editar" 
                                    data-categoria-id="${cat.id}" 
                                    data-permiso="editar" 
                                    ${permiso.puede_editar ? 'checked' : ''}>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input permiso-eliminar" 
                                    data-categoria-id="${cat.id}" 
                                    data-permiso="eliminar" 
                                    ${permiso.puede_eliminar ? 'checked' : ''}>
                            </td>
                        </tr>
                    `;
            }).join('');

            // Agregar event listener para dependencias de permisos
            agregarDependenciasPermisos();
        }

        // Agregar dependencias entre permisos
        function agregarDependenciasPermisos() {
            const checkboxesVer = document.querySelectorAll('.permiso-ver');

            checkboxesVer.forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    const categoriaId = this.dataset.categoriaId;
                    const otrosPermisos = document.querySelectorAll(`[data-categoria-id="${categoriaId}"]:not(.permiso-ver)`);

                    if (!this.checked) {
                        // Si se desmarca "Ver", desmarcar todos los demás permisos
                        otrosPermisos.forEach(cb => cb.checked = false);
                    }
                });
            });

            // Si se marca cualquier permiso que no sea "Ver", marcar automáticamente "Ver"
            const otrosCheckboxes = document.querySelectorAll('.permiso-crear, .permiso-editar, .permiso-eliminar');
            otrosCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    if (this.checked) {
                        const categoriaId = this.dataset.categoriaId;
                        const checkboxVer = document.querySelector(`.permiso-ver[data-categoria-id="${categoriaId}"]`);
                        if (checkboxVer) {
                            checkboxVer.checked = true;
                        }
                    }
                });
            });
        }

        // Ver detalles del rol
        async function verRol(id) {
            try {
                const response = await fetch(ROUTES.showRole.replace(':id', id), {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    mostrarDetallesRol(data.data);
                    modalVerRol.show();
                } else {
                    mostrarError('Error al cargar el rol');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarError('Error de conexión');
            }
        }

        // Mostrar detalles del rol
        function mostrarDetallesRol(role) {
            document.getElementById('verNombre').textContent = role.nombre;
            document.getElementById('verCreatedAt').textContent = role.created_at;
            document.getElementById('verUpdatedAt').textContent = role.updated_at;

            const tbody = document.getElementById('verPermisosBody');
            const permisosConAcceso = role.permisos.filter(p => p.puede_ver);

            if (permisosConAcceso.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">Sin permisos asignados</td></tr>';
                return;
            }

            tbody.innerHTML = permisosConAcceso.map(permiso => `
                    <tr>
                        <td>${permiso.categoria_nombre}</td>
                        <td class="text-center">
                            ${permiso.puede_ver ? '<i class="ti ti-check text-success f-20"></i>' : '<i class="ti ti-x text-danger f-20"></i>'}
                        </td>
                        <td class="text-center">
                            ${permiso.puede_crear ? '<i class="ti ti-check text-success f-20"></i>' : '<i class="ti ti-x text-danger f-20"></i>'}
                        </td>
                        <td class="text-center">
                            ${permiso.puede_editar ? '<i class="ti ti-check text-success f-20"></i>' : '<i class="ti ti-x text-danger f-20"></i>'}
                        </td>
                        <td class="text-center">
                            ${permiso.puede_eliminar ? '<i class="ti ti-check text-success f-20"></i>' : '<i class="ti ti-x text-danger f-20"></i>'}
                        </td>
                    </tr>
                `).join('');
        }

        // Editar permisos del rol
        async function editarRol(id) {
            try {
                const response = await fetch(ROUTES.showRole.replace(':id', id), {
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    document.getElementById('editNombreRol').textContent = data.data.nombre;
                    document.getElementById('roleId').value = data.data.id;
                    renderCategoriasForm(data.data.permisos);
                    modalEditarRol.show();
                } else {
                    mostrarError('Error al cargar el rol');
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarError('Error de conexión');
            }
        }

        // Guardar permisos
        async function guardarPermisos(e) {
            e.preventDefault();

            const roleId = document.getElementById('roleId').value;

            // Recopilar permisos
            const permisos = [];
            const checkboxesVer = document.querySelectorAll('.permiso-ver');

            checkboxesVer.forEach(checkbox => {
                const categoriaId = parseInt(checkbox.dataset.categoriaId);
                const puedeVer = checkbox.checked;
                const puedeCrear = document.querySelector(`.permiso-crear[data-categoria-id="${categoriaId}"]`).checked;
                const puedeEditar = document.querySelector(`.permiso-editar[data-categoria-id="${categoriaId}"]`).checked;
                const puedeEliminar = document.querySelector(`.permiso-eliminar[data-categoria-id="${categoriaId}"]`).checked;

                if (puedeVer) {
                    permisos.push({
                        categoria_id: categoriaId,
                        puede_ver: puedeVer,
                        puede_crear: puedeCrear,
                        puede_editar: puedeEditar,
                        puede_eliminar: puedeEliminar
                    });
                }
            });

            const payload = {
                permisos: permisos
            };

            try {
                const url = ROUTES.updateRole.replace(':id', roleId);

                const response = await fetch(url, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (data.success) {
                    mostrarExito(data.message);
                    modalEditarRol.hide();
                    cargarRoles();
                } else {
                    mostrarError(data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                mostrarError('Error de conexión');
            }
        }

        // Seleccionar todos los permisos
        function seleccionarTodos() {
            document.querySelectorAll('#permisosTableBody input[type="checkbox"]').forEach(cb => {
                cb.checked = true;
            });
        }

        // Deseleccionar todos los permisos
        function deseleccionarTodos() {
            document.querySelectorAll('#permisosTableBody input[type="checkbox"]').forEach(cb => {
                cb.checked = false;
            });
        }

        // Toggle todos los checkboxes de un tipo
        function toggleAllCheckboxes(tipo, checked) {
            document.querySelectorAll(`.permiso-${tipo}`).forEach(cb => {
                cb.checked = checked;

                // Si se activa algún permiso que no sea "ver", activar también "ver"
                if (checked && tipo !== 'ver') {
                    const categoriaId = cb.dataset.categoriaId;
                    const checkboxVer = document.querySelector(`.permiso-ver[data-categoria-id="${categoriaId}"]`);
                    if (checkboxVer) {
                        checkboxVer.checked = true;
                    }
                }

                // Si se desactiva "ver", desactivar todos los demás
                if (!checked && tipo === 'ver') {
                    const categoriaId = cb.dataset.categoriaId;
                    document.querySelectorAll(`[data-categoria-id="${categoriaId}"]:not(.permiso-ver)`).forEach(otherCb => {
                        otherCb.checked = false;
                    });
                }
            });
        }

        // Mostrar mensaje de éxito
        function mostrarExito(mensaje) {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: mensaje,
                timer: 3000,
                showConfirmButton: false
            });
        }

        // Mostrar mensaje de error
        function mostrarError(mensaje) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: mensaje
            });
        }
    </script>
@endpush