<aside class="sidebar flex flex-col p-0 fixed shadow-lg" style="top:14vh; left:0; width:16.666%; height:calc(116vh - 28vh); background-image: linear-gradient(180deg, rgba(0,0,0,0.03), rgba(255,255,255,0.02));">
    <div class="flex flex-col items-center text-center p-4 border-b bg-black/5">
        <div class="rounded-full overflow-hidden border-4 border-white mb-3" style="width:72px; height:72px;">
            <img src="{{ asset('imagenes/avatar.png') }}" class="w-full h-full object-cover" alt="Usuario">
        </div>
        <h5 class="font-semibold mb-1 truncate">{{ auth('analyst')->check() ? auth('analyst')->user()->nombre : '' }}</h5>
        <span class="text-sm bg-white/50 px-2 py-1 rounded-full block w-full">
            @if(auth('analyst')->check() && auth('analyst')->user()->roles->count() > 0)
                {{ auth('analyst')->user()->roles->first()->name }}
            @endif
        </span>
    </div>

    <nav class="flex-1 overflow-auto">
        <ul class="flex flex-col mb-auto overflow-x-hidden text-sm mt-3">
            @if(auth('analyst')->user()->hasPermission('view_cartelera'))
            <li>
                <a href="{{ url('cartelera') }}" class="flex items-center pl-4 py-3 {{ $activePage == 'cartelera' ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-white/30' }} rounded-r">
                    <i class="bi bi-house mr-2"></i>
                    <span>Cartelera</span>
                </a>
            </li>
            @endif
            @if(auth('analyst')->user()->hasPermission('view_biblioteca'))
            <li>
                <a href="{{ url('library') }}" class="flex items-center pl-4 py-3 {{ $activePage == 'biblioteca' ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-white/30' }} rounded-r">
                    <i class="bi bi-book-fill mr-2"></i>
                    <span>Fichas</span>
                </a>
            </li>
            @endif
            @if(auth('analyst')->user()->hasPermission('create_assets'))
            <li>
                <a href="{{ url('ficha') }}" class="flex items-center pl-4 py-3 {{ $activePage == 'crear' ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-white/30' }} rounded-r">
                    <i class="bi bi-pencil-fill mr-2"></i>
                    <span>Crear ficha nueva</span>
                </a>
            </li>
            @endif
            @if(auth('analyst')->user()->hasPermission('view_reports'))
            <li>
                <a href="{{ url('reportes') }}" class="flex items-center pl-4 py-3 {{ $activePage == 'reportes' ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-white/30' }} rounded-r">
                    <i class="bi bi-file-earmark-bar-graph-fill mr-2"></i>
                    <span>Reportes</span>
                </a>
            </li>
            @endif
            @if(auth('analyst')->user()->hasPermission('manage_users') || auth('analyst')->user()->hasPermission('manage_roles'))
            <li class="has-submenu">
                <a href="#" class="flex items-center pl-4 py-3 {{ in_array($activePage, ['usuarios', 'roles']) ? 'bg-blue-600 text-white' : 'text-gray-900 hover:bg-white/30' }} rounded-r">
                    <i class="bi bi-people-fill mr-2"></i>
                    <span>Gestionar usuarios</span>
                    <i class="bi bi-chevron-down submenu-icon ml-auto mr-4"></i>
                </a>
                <ul class="submenu pl-3 {{ in_array($activePage, ['usuarios', 'roles']) ? '' : 'hidden' }} mt-2">
                    @if(auth('analyst')->user()->hasPermission('manage_users'))
                    <li>
                        <a href="{{ url('usuarios') }}" class="flex items-center pl-4 py-2 {{ $activePage == 'usuarios' ? 'bg-blue-500 text-white' : 'text-gray-900' }} rounded-r">
                            <i class="bi bi-gear-fill mr-2"></i>
                            <span>Usuarios</span>
                        </a>
                    </li>
                    @endif
                    @if(auth('analyst')->user()->hasPermission('manage_roles'))
                    <li>
                        <a href="{{ url('roles') }}" class="flex items-center pl-4 py-2 {{ $activePage == 'roles' ? 'bg-blue-500 text-white' : 'text-gray-900' }} rounded-r">
                            <i class="bi bi-lock-fill mr-2"></i>
                            <span>Roles</span>
                        </a>
                    </li>
                    @endif
                </ul>
            </li>
            @endif
        </ul>
    </nav>

    <div class="border-t p-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex items-center pl-4 py-2 text-sm text-gray-900 w-full text-left hover:bg-white/30 rounded-r">
                <i class="bi bi-box-arrow-right mr-2"></i>
                <span class="truncate">Cerrar Sesión</span>
            </button>
        </form>
    </div>
    <div class="border-t p-3 text-center footer-logo bg-white/50">
        <img src="{{ asset('imagenes/somosAIT.png') }}" alt="Logo_AIT" class="inline-block" style="height:50px;">
    </div>
</aside>
