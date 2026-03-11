<!-- [ Header Topbar ] start -->
<header class="pc-header">
    <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <!-- ======= Menu collapse Icon ===== -->
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>
        </div>
        <!-- [Mobile Media Block end] -->
        <div class="ms-auto">
            <ul class="list-unstyled">
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
                        <img src="{{ auth()->user()->imagen ? asset('storage/' . auth()->user()->imagen) : asset('resources/admin/images/user/default-avatar.jpg') }}"
                            alt="user-image" class="user-avtar" id="header-user-avatar-top">
                        <span id="header-user-name-top">{{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header">
                            <div class="d-flex mb-1">
                                <div class="flex-shrink-0">
                                    <img src="{{ auth()->user()->imagen ? asset('storage/' . auth()->user()->imagen) : asset('resources/admin/images/user/default-avatar.jpg') }}"
                                        alt="user-image" class="user-avtar wid-35" id="header-user-avatar-dropdown">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1" id="header-user-name-dropdown">{{ auth()->user()->name }}</h6>
                                    <span id="header-user-role">{{ auth()->user()->role->nombre ?? 'Sin rol' }}</span>
                                </div>
                                <a href="#!" class="pc-head-link bg-transparent" onclick="confirmLogout(event)">
                                    <i class="ti ti-power text-danger"></i>
                                </a>
                            </div>
                        </div>
                        <ul class="nav drp-tabs nav-fill nav-tabs" id="mydrpTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="drp-t1" data-bs-toggle="tab"
                                    data-bs-target="#drp-tab-1" type="button" role="tab" aria-controls="drp-tab-1"
                                    aria-selected="true"><i class="ti ti-user"></i> Perfil</button>
                            </li>
                        </ul>
                        <div class="tab-content" id="mysrpTabContent">
                            <div class="tab-pane fade show active" id="drp-tab-1" role="tabpanel"
                                aria-labelledby="drp-t1" tabindex="0">
                                @if(auth()->user()->hasRole('administrador'))
                                    <a href="{{ route('admin-profile') }}" class="dropdown-item">
                                        <i class="ti ti-user"></i>
                                        <span>Ver perfil</span>
                                    </a>
                                    <a href="{{ route('admin-documents') }}" class="dropdown-item">
                                        <i class="ti ti-wallet"></i>
                                        <span>Documentos</span>
                                    </a>
                                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="confirmLogout(event)">
                                        <i class="ti ti-power"></i>
                                        <span>Cerrar sesión</span>
                                    </a>
                                @endif
                                @if(auth()->user()->hasRole('juridico'))
                                    <a href="{{ route('juridico-profile') }}" class="dropdown-item">
                                        <i class="ti ti-user"></i>
                                        <span>Ver perfil</span>
                                    </a>
                                    <a href="{{ route('juridico-documents') }}" class="dropdown-item">
                                        <i class="ti ti-wallet"></i>
                                        <span>Documentos</span>
                                    </a>
                                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="confirmLogout(event)">
                                        <i class="ti ti-power"></i>
                                        <span>Cerrar sesión</span>
                                    </a>
                                @endif
                                @if(auth()->user()->hasRole('notificador'))
                                    <a href="{{ route('notificador-profile') }}" class="dropdown-item">
                                        <i class="ti ti-user"></i>
                                        <span>Ver perfil</span>
                                    </a>
                                    <a href="{{ route('notificador-documents') }}" class="dropdown-item">
                                        <i class="ti ti-wallet"></i>
                                        <span>Documentos</span>
                                    </a>
                                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="confirmLogout(event)">
                                        <i class="ti ti-power"></i>
                                        <span>Cerrar sesión</span>
                                    </a>
                                @endif
                                @if(auth()->user()->hasRole('contador'))
                                    <a href="{{ route('contador-profile') }}" class="dropdown-item">
                                        <i class="ti ti-user"></i>
                                        <span>Ver perfil</span>
                                    </a>
                                    <a href="{{ route('contador-documents') }}" class="dropdown-item">
                                        <i class="ti ti-wallet"></i>
                                        <span>Documentos</span>
                                    </a>
                                    <a href="{{ route('logout') }}" class="dropdown-item" onclick="confirmLogout(event)">
                                        <i class="ti ti-power"></i>
                                        <span>Cerrar sesión</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
<!-- [ Header ] end -->

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<script>
    function confirmLogout(event) {
        event.preventDefault();

        Swal.fire({
            title: '¿Cerrar sesión?',
            text: "Tu sesión actual se cerrará",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#125b4d',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('logout-form').submit();
            }
        });
    }

    window.updateHeaderUserInfo = function (userData) {
        const avatarTop = document.getElementById('header-user-avatar-top');
        const avatarDropdown = document.getElementById('header-user-avatar-dropdown');
        if (avatarTop) avatarTop.src = userData.imagen;
        if (avatarDropdown) avatarDropdown.src = userData.imagen;

        const nameTop = document.getElementById('header-user-name-top');
        const nameDropdown = document.getElementById('header-user-name-dropdown');
        if (nameTop) nameTop.textContent = userData.name;
        if (nameDropdown) nameDropdown.textContent = userData.name;

        const role = document.getElementById('header-user-role');
        if (role) role.textContent = userData.role;
    };
</script>