<nav class="navbar-static navbar-cultural" role="navigation" aria-label="Navegación principal">
    <div class="container">
        <div class="navbar-content">
            <a href="{{ route('client.index') }}" class="navbar-brand">
                <div class="logo-wrapper">
                    <img src="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}" alt="Institución"
                        class="logo-img">
                    <div class="logo-glyph"></div>
                </div>
                <span style="font-size: small;">Centro de Conciliación <br>Laboral del Estado de Tlaxcala</span>
            </a>
            <button class="hamburger hamburger-cultural" aria-label="Menú de navegación" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="navbar-menu">
                <a href="{{ route('client.index') }}"
                    class="nav-link nav-link-cultural {{ Route::is('client.index', 'Inicio') ? 'active' : '' }}"
                    aria-current="page">
                    <span class="link-text">Inicio</span>
                    <span class="link-glyph"></span>
                </a>

                <a href="{{ route('client.aboutUs') }}"
                    class="nav-link nav-link-cultural {{ Route::is('client.aboutUs') ? 'active' : '' }}">
                    <span class="link-text">Conócenos</span>
                    <span class="link-glyph"></span>
                </a>

                <a href="{{route('client.activities')}}"
                    class="nav-link nav-link-cultural {{ Route::is('client.activities') ? 'active' : '' }}">
                    <span class="link-text">Actividades</span>
                    <span class="link-glyph"></span>
                </a>

                <a href="{{route('client.legal')}}"
                    class="nav-link nav-link-cultural {{ Route::is('client.legal') ? 'active' : '' }}">
                    <span class="link-text">Transparencia</span>
                    <span class="link-glyph"></span>
                </a>
                <a href="{{route('client.contact')}}"
                    class="nav-link nav-link-cultural {{ Route::is('client.contact') ? 'active' : '' }}">
                    <span class="link-text">Contacto</span>
                    <span class="link-glyph"></span>
                </a>
                <button class="btn-login btn-login-cultural"
                    onclick="window.location.href='{{ route('Inicio-Sesion') }}'" aria-label="Iniciar sesión">
                    <i class="bi bi-person-circle"></i>
                    <span>Iniciar Sesión</span>
                </button>
                <button class="theme-toggle theme-toggle-cultural" aria-label="Cambiar tema">
                    <i class="bi bi-moon-stars"></i>
                </button>
            </div>
        </div>
    </div>
</nav>

<div class="mobile-menu-backdrop"></div>