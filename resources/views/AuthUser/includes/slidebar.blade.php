<!-- [ Sidebar Menu] start -->
<nav class="pc-sidebar">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('admin-index') }}" class="b-brand text-primary">
                <img src="{{ asset('resources/admin/images/ccltlax-logo-sf_redimensionada.png') }}"
                    class="img-fluid logo-lg" alt="logo">
            </a>
        </div>

        <div class="navbar-content">
            <ul class="pc-navbar">
                @auth
                    @php
                        $roleSidebars = [
                            'administrador' => 'AuthUser.components.slidebar.admin',
                            'juridico' => 'AuthUser.components.slidebar.juridico',
                            'notificador' => 'AuthUser.components.slidebar.notificador',
                            'contador' => 'AuthUser.components.slidebar.contador',
                        ];

                        $user = auth()->user();

                        foreach ($roleSidebars as $role => $view) {
                            if ($user->hasRole($role)) {
                                echo view($view)->render();
                                break; 
                            }
                        }
                    @endphp
                @endauth
            </ul>
        </div>
    </div>
</nav>
<!-- [ Sidebar Menu ] end -->