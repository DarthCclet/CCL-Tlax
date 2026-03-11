<li class="pc-item pc-caption">
    <label>Gestión documental</label>
    <i class="ti ti-dashboard"></i>
</li>
<li class="{{ request()->routeIs('notificador-documents*') ? 'pc-item active' : 'pc-item' }}">
    <a href="{{ route('notificador-documents') }}" class="pc-link">
        <span class="pc-micon"><i class="ti ti-file-text"></i></span>
        <span class="pc-mtext">Documentos</span>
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
        <li class="pc-item"><a class="pc-link" href="#!">Centro de ayuda</a></li>
    </ul>
</li>