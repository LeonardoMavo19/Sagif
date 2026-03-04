<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Editar Rol - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'roles'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <div class="flex items-center mb-4">
                    <a href="{{ route('roles.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                    <h2 class="text-2xl font-semibold">Editar Rol: {{ $role->name }}</h2>
                </div>

                <!-- Error Messages -->
                @if($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="bg-white rounded shadow border p-6">
                    <form method="POST" action="{{ route('roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre del Rol *</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $role->name) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="md:col-span-2">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Descripción</label>
                                <textarea name="description" id="description" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $role->description) }}</textarea>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Permisos</label>
                                <div class="bg-gray-50 p-4 rounded-md border">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        @php
                                            $permissionMap = [
                                                'create_assets' => 'Crear Activos',
                                                'edit_assets' => 'Editar Activos',
                                                'delete_assets' => 'Eliminar Activos',
                                                'view_reports' => 'Ver Reportes',
                                                'manage_users' => 'Gestionar Usuarios',
                                                'manage_roles' => 'Gestionar Roles'
                                            ];
                                        @endphp
                                        @foreach($permissions as $permission)
                                            <label class="flex items-center">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                                       {{ $role->permissions->contains($permission->id) || in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}
                                                       class="mr-2">
                                                <span class="text-sm">{{ $permissionMap[$permission->name] ?? $permission->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <small class="text-gray-500 mt-1 block">Seleccione los permisos que tendrá este rol</small>
                            </div>

                            <div class="md:col-span-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $role->is_active) ? 'checked' : '' }} class="mr-2">
                                    <span class="text-sm font-medium text-gray-700">Rol Activo</span>
                                </label>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('roles.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Actualizar Rol
                            </button>
                        </div>
                    </form>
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
    </script>
</body>
</html>
