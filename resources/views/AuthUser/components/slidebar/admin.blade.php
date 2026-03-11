<li class="{{ request()->routeIs('admin-index*') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-index') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
        <span class="pc-mtext">Tablero</span>
    </a>
</li>

<li class="pc-item pc-caption">
    <label>Gestión documental</label>
    <i class="ti ti-dashboard"></i>
</li>
<li class="{{ request()->routeIs('admin-documents*') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-documents') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-file-text"></i></span>
        <span class="pc-mtext">Documentos</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin-sections*') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-sections') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-layout-grid"></i></span>
        <span class="pc-mtext">Secciones</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin-announcements-public') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-announcements-public') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-news"></i></span>
        <span class="pc-mtext">Anuncios en página</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin-activities') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-activities') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-activity"></i></span>
        <span class="pc-mtext">Actividades recientes</span>
    </a>
</li>

<li class="pc-item pc-caption">
    <label>Gestión del sistema</label>
    <i class="ti ti-dashboard"></i>
</li>
<li class="{{ request()->routeIs('admin-users*') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-users') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-users"></i></span>
        <span class="pc-mtext">Usuarios</span>
    </a>
</li>
<li class="{{ request()->routeIs('admin-roles') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('admin-roles') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-mask"></i></span>
        <span class="pc-mtext">Roles</span>
    </a>
</li>

<li class="pc-item pc-hasmenu">
    <a href="#!" class="pc-link">
        <span class="pc-micon"><i class="ti ti-settings"></i></span>
        <span class="pc-mtext">Configuraciones</span>
        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
    </a>
    <ul class="pc-submenu">
        <li class="pc-item"><a class="pc-link" href="{{ route($rolePrefix . '-profile') }}">Perfil y preferencias</a>
        </li>
    </ul>
</li>