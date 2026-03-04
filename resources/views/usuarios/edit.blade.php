<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Editar Usuario - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'usuarios'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <div class="flex items-center mb-4">
                    <a href="{{ route('usuarios.index') }}" class="text-blue-600 hover:text-blue-800 mr-4">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                    <h2 class="text-2xl font-semibold">Editar Usuario: {{ $user->nombre }}</h2>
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
                    <form method="POST" action="{{ route('usuarios.update', $user->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nombre Completo *</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->nombre) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-500 @enderror" required>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="indicador" class="block text-sm font-medium text-gray-700 mb-2">Indicador</label>
                                <input type="text" name="indicador" id="indicador" value="{{ old('indicador', $user->indicador) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="gerencia" class="block text-sm font-medium text-gray-700 mb-2">Gerencia</label>
                                <input type="text" name="gerencia" id="gerencia" value="{{ old('gerencia', $user->gerencia) }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label for="roles" class="block text-sm font-medium text-gray-700 mb-2">Roles</label>
                                <select name="roles[]" id="roles" multiple
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" size="4">
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}"
                                                {{ $user->roles->contains($role->id) || in_array($role->id, old('roles', [])) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-gray-500 mt-1 block">Mantén presionado Ctrl (o Cmd en Mac) para seleccionar múltiples roles</small>
                            </div>

                            <div class="md:col-span-2">
                                <div class="bg-gray-50 p-4 rounded-md">
                                    <label class="flex items-center">
                                        <input type="checkbox" id="changePasswordCheckbox" class="mr-2">
                                        <span class="text-sm font-medium text-gray-700">Cambiar contraseña</span>
                                    </label>
                                </div>
                            </div>

                            <div id="passwordFields" class="hidden md:col-span-2">
                                <div class="bg-yellow-50 p-4 rounded-md border border-yellow-200">
                                    <h4 class="text-sm font-medium text-yellow-800 mb-3">Cambiar Contraseña</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Nueva Contraseña *</label>
                                            <input type="password" name="password" id="password"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-500 @enderror">
                                            @error('password')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmar Nueva Contraseña *</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation"
                                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex justify-end space-x-3">
                            <a href="{{ route('usuarios.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                Actualizar Usuario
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

        // Password change toggle
        const changePasswordCheckbox = document.getElementById('changePasswordCheckbox');
        const passwordFields = document.getElementById('passwordFields');

        changePasswordCheckbox?.addEventListener('change', function(){
            if (this.checked) {
                passwordFields.classList.remove('hidden');
                document.getElementById('password').required = true;
                document.getElementById('password_confirmation').required = true;
            } else {
                passwordFields.classList.add('hidden');
                document.getElementById('password').required = false;
                document.getElementById('password_confirmation').required = false;
                document.getElementById('password').value = '';
                document.getElementById('password_confirmation').value = '';
            }
        });
    </script>
</body>
</html>
