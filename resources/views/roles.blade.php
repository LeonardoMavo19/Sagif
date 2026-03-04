<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Gestión de Roles - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'roles'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <h2 class="mb-4 text-2xl font-semibold">Gestión de Roles</h2>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <div></div>
                    <a href="{{ route('roles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded inline-block">
                        <i class="bi bi-plus-circle mr-2"></i>Agregar Rol
                    </a>
                </div>

                <div class="bg-white rounded shadow border">
                    <div class="px-4 py-2 border-b bg-gray-50"><h5>Lista de Roles</h5></div>
                    <div class="p-4 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descripción</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permisos</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha Creación</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($roles as $role)
                                <tr data-role-id="{{ $role->id }}">
                                    <td class="px-4 py-2">{{ $role->id }}</td>
                                    <td class="px-4 py-2">{{ $role->name }}</td>
                                    <td class="px-4 py-2">{{ $role->description ?: '-' }}</td>
                                    <td class="px-4 py-2">{{ $role->permissions->count() }}</td>
                                    <td class="px-4 py-2">
                                        <span class="inline-block {{ $role->is_active ? 'bg-green-500' : 'bg-red-500' }} text-white px-2 py-1 rounded text-xs">
                                            {{ $role->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2">{{ $role->created_at ? $role->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('roles.edit', $role->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-sm mr-1 inline-block" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('roles.toggle', $role->id) }}" method="POST" class="inline mr-1">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white px-2 py-1 rounded text-sm" title="Cambiar Estado">
                                                <i class="bi bi-toggle-on"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-sm" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este rol? Esta acción no se puede deshacer.')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        No hay roles registrados
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Script para submenús
        const submenuContainers = document.querySelectorAll('.has-submenu');

        submenuContainers.forEach(submenuContainer => {
            const submenu = submenuContainer.querySelector('.submenu');
            const a = submenuContainer.querySelector('a');
            const flecha = submenuContainer.querySelector('.submenu-icon');
            a.addEventListener('click', function(e) {
                e.preventDefault();
                if (submenu.classList.contains('hidden')) {
                    submenu.classList.remove('hidden');
                    flecha.classList.remove('bi-chevron-down');
                    flecha.classList.add('bi-chevron-up');
                } else {
                    submenu.classList.add('hidden');
                    flecha.classList.remove('bi-chevron-up');
                    flecha.classList.add('bi-chevron-down');
                }
            })
        });

        // Ocultar mensajes después de 2 segundos
        setTimeout(function() {
            const successMessage = document.querySelector('.bg-green-100');
            const errorMessage = document.querySelector('.bg-red-100');
            if (successMessage) {
                successMessage.style.display = 'none';
            }
            if (errorMessage) {
                errorMessage.style.display = 'none';
            }
        }, 2000);
    </script>
</body>
</html>
