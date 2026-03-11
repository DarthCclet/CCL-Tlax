@extends('AuthUser.common_layout')

@push('styles')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap"
        id="main-font-link">
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/tabler-icons.min.css') }}">
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/feather.css') }}">
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/fontawesome.css') }}">
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('resources/admin/fonts/material.css') }}">
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style.css') }}" id="main-style-link">
    <link rel="stylesheet" href="{{ asset('resources/admin/css/style-preset.css') }}">
@endpush

@section('content')
    <!-- [ Main Content ] start --> 
    <div class="pc-container">
        <div class="pc-content">
            @auth
                @if(auth()->user()->hasRole('administrador'))
                    @include('AuthUser.components.breadcrumb', [
                        'title' => 'Perfil de usuario',
                        'breadcrumbs' => [
                            ['title' => 'Inicio', 'route' => 'admin-index'],
                            ['title' => 'Tablero', 'route' => 'admin-index'],
                            ['title' => 'Perfil', 'active' => true]
                        ]
                    ])
                @endif
                @if(auth()->user()->hasRole('juridico'))
                    @include('AuthUser.components.breadcrumb', [
                        'title' => 'Perfil de usuario',
                        'breadcrumbs' => [
                            ['title' => 'Inicio', 'route' => 'juridico-index'],
                            ['title' => 'Tablero', 'route' => 'juridico-index'],
                            ['title' => 'Perfil', 'active' => true]
                        ]
                    ])
                @endif
                @if(auth()->user()->hasRole('notificador'))
                    @include('AuthUser.components.breadcrumb', [
                        'title' => 'Perfil de usuario',
                        'breadcrumbs' => [
                            ['title' => 'Inicio', 'route' => 'notificador-documents'],
                            ['title' => 'Tablero', 'route' => 'notificador-documents'],
                            ['title' => 'Perfil', 'active' => true]
                        ]
                    ])
                @endif
            @endauth
            <!-- [ Main Content ] start -->
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body position-relative">
                                    <div class="text-center">
                                        <div class="chat-avtar d-inline-flex mx-auto">
                                            <img class="rounded-circle img-fluid wid-120" id="profile-image-display"
                                                src="{{ $user->imagen ? asset('storage/' . $user->imagen) : asset('resources/admin/images/user/default-avatar.jpg') }}" 
                                                alt="User image">
                                        </div>
                                        <h5 class="mt-3" id="profile-name-display">{{ $user->name }}</h5>
                                        <p class="text-muted" id="profile-role-display">{{ $user->role->nombre ?? 'Sin rol' }}</p>
                                    </div>
                                    <div class="nav flex-column nav-pills list-group list-group-flush user-sett-tabs"
                                        id="user-set-tab" role="tablist" aria-orientation="vertical">
                                        <a class="nav-link list-group-item list-group-item-action active" id="user-tab-1"
                                            data-bs-toggle="pill" href="#user-cont-1" role="tab">
                                            <span class="f-w-500"><i class="ti ti-user m-r-10"></i>Información personal</span>
                                        </a>
                                        <a class="nav-link list-group-item list-group-item-action" id="user-tab-3"
                                            data-bs-toggle="pill" href="#user-cont-3" role="tab">
                                            <span class="f-w-500"><i class="ti ti-lock m-r-10"></i>Cambiar contraseña</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="tab-content" id="user-set-tabContent">
                                <div class="tab-pane fade show active" id="user-cont-1" role="tabpanel">
                                    <div class="card">
                                        <form id="profile-form" enctype="multipart/form-data">
                                            @csrf
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h5>Información personal</h5>
                                                        <hr class="mb-4">
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Nombre completo <span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" id="name" name="name" 
                                                                value="{{ $user->name }}" required>
                                                            <small class="text-danger d-none" id="name-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Nick/Usuario</label>
                                                            <input type="text" class="form-control" id="nick" name="nick" 
                                                                value="{{ $user->nick }}">
                                                            <small class="text-danger d-none" id="nick-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Correo electrónico <span class="text-danger">*</span></label>
                                                            <input type="email" class="form-control" id="email" name="email"
                                                                value="{{ $user->email }}" required>
                                                            <small class="text-danger d-none" id="email-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Puesto</label>
                                                            <input type="text" class="form-control" 
                                                                value="{{ $user->role->nombre ?? 'Sin rol' }}" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12">
                                                        <div class="form-group">
                                                            <label class="form-label">Fotografía de perfil</label>
                                                            <input type="file" class="form-control" id="imagen" name="imagen" 
                                                                accept="image/jpeg,image/png,image/jpg,image/gif">
                                                            <small class="text-muted">Formatos permitidos: JPG, PNG, GIF. Tamaño máximo: 2MB</small>
                                                            <small class="text-danger d-none" id="imagen-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12" id="preview-container" style="display: none;">
                                                        <div class="form-group">
                                                            <label class="form-label">Vista previa:</label>
                                                            <div class="text-center">
                                                                <img id="image-preview" src="" alt="Preview" 
                                                                    class="rounded-circle img-fluid" style="max-width: 150px;">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer text-end btn-page">
                                                <button type="submit" class="btn btn-primary" id="save-profile-btn">
                                                    <span class="btn-text">Guardar cambios</span>
                                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="user-cont-3" role="tabpanel">
                                    <div class="card">
                                        <form id="password-form">
                                            @csrf
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-12">
                                                        <h5>Cambiar contraseña</h5>
                                                        <hr class="mb-4">
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label class="form-label">Contraseña actual <span class="text-danger">*</span></label>
                                                            <input type="password" class="form-control" 
                                                                id="current_password" name="current_password" required>
                                                            <small class="text-danger d-none" id="current_password-error"></small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="form-label">Nueva contraseña <span class="text-danger">*</span></label>
                                                            <input type="password" class="form-control" 
                                                                id="new_password" name="new_password" required>
                                                            <small class="text-danger d-none" id="new_password-error"></small>
                                                        </div>
                                                        <div class="form-group">
                                                            <label class="form-label">Confirmar contraseña <span class="text-danger">*</span></label>
                                                            <input type="password" class="form-control" 
                                                                id="new_password_confirmation" name="new_password_confirmation" required>
                                                            <small class="text-danger d-none" id="new_password_confirmation-error"></small>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <h5>Tu nueva contraseña debe contener:</h5>
                                                        <ul class="list-group list-group-flush">
                                                            <li class="list-group-item"><i class="ti ti-circle-check me-2 text-success"></i> Al menos 8 caracteres</li>
                                                            <li class="list-group-item"><i class="ti ti-circle-check me-2 text-success"></i> Al menos una letra minúscula y una mayúscula (a-z y A-Z)</li>
                                                            <li class="list-group-item"><i class="ti ti-circle-check me-2 text-success"></i> Al menos un número (0-9)</li>
                                                            <li class="list-group-item"><i class="ti ti-circle-check me-2 text-success"></i> Al menos un símbolo (!"#$%&/(|))</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer text-end btn-page">
                                                <button type="submit" class="btn btn-primary" id="update-password-btn">
                                                    <span class="btn-text">Actualizar contraseña</span>
                                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->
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
        const userRole = '{{ auth()->user()->role->nombre ?? "admin" }}';
        const routePrefix = userRole === 'administrador' ? 'admin' : userRole;
        
        const updateProfileUrl = `/${routePrefix}/profile/update`;
        const updatePasswordUrl = `/${routePrefix}/profile/update-password`;

        document.getElementById('imagen').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2048000) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'La imagen no debe superar los 2MB'
                    });
                    e.target.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                    document.getElementById('preview-container').style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                document.getElementById('preview-container').style.display = 'none';
            }
        });

        function clearError(inputId) {
            const errorElement = document.getElementById(`${inputId}-error`);
            if (errorElement) {
                errorElement.classList.add('d-none');
                errorElement.textContent = '';
            }
            const inputElement = document.getElementById(inputId);
            if (inputElement) {
                inputElement.classList.remove('is-invalid');
            }
        }

        function showErrors(errors) {
            Object.keys(errors).forEach(key => {
                const errorElement = document.getElementById(`${key}-error`);
                const inputElement = document.getElementById(key);
                if (errorElement && inputElement) {
                    errorElement.textContent = errors[key][0];
                    errorElement.classList.remove('d-none');
                    inputElement.classList.add('is-invalid');
                }
            });
        }

        ['name', 'nick', 'email', 'imagen', 'current_password', 'new_password', 'new_password_confirmation'].forEach(field => {
            const element = document.getElementById(field);
            if (element) {
                element.addEventListener('input', () => clearError(field));
            }
        });

        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('save-profile-btn');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');
            
            btn.disabled = true;
            btnText.textContent = 'Guardando...';
            spinner.classList.remove('d-none');

            ['name', 'nick', 'email', 'imagen'].forEach(clearError);

            const formData = new FormData(this);

            fetch(updateProfileUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('profile-name-display').textContent = data.user.name;
                    document.getElementById('profile-image-display').src = data.user.imagen;
                    
                    if (typeof window.updateHeaderUserInfo === 'function') {
                        window.updateHeaderUserInfo(data.user);
                    }
                    
                    document.getElementById('preview-container').style.display = 'none';
                    document.getElementById('imagen').value = '';

                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Ocurrió un error al actualizar el perfil'
                    });
                }
            })
            .catch(error => {
                if (error.response && error.response.status === 422) {
                    showErrors(error.response.data.errors);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al procesar la solicitud'
                    });
                }
            })
            .finally(() => {
                btn.disabled = false;
                btnText.textContent = 'Guardar cambios';
                spinner.classList.add('d-none');
            });
        });

        document.getElementById('password-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('update-password-btn');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner-border');
            
            btn.disabled = true;
            btnText.textContent = 'Actualizando...';
            spinner.classList.remove('d-none');
            ['current_password', 'new_password', 'new_password_confirmation'].forEach(clearError);

            const formData = new FormData(this);

            fetch(updatePasswordUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok) {
                    if (response.status === 422) {
                        showErrors(data.errors || {});
                        throw new Error(data.message || 'Error de validación');
                    }
                    throw new Error(data.message || 'Error al actualizar la contraseña');
                }
                return data;
            })
            .then(data => {
                if (data.success) {
                    document.getElementById('password-form').reset();

                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Ocurrió un error al actualizar la contraseña'
                });
            })
            .finally(() => {
                btn.disabled = false;
                btnText.textContent = 'Actualizar contraseña';
                spinner.classList.add('d-none');
            });
        });
    </script>
@endpush