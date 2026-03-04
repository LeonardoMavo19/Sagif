<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .form-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-section h6 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 0.5rem;
        }
        .input-group {
            margin-bottom: 1rem;
        }
        .input-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }
        .input-group input, .input-group select, .input-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.875rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }
        .card-dashboard {
            transition: transform 0.2s;
        }
        .card-dashboard:hover {
            transform: translateY(-5px);
        }
    </style>
    <title>Cartelera - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'cartelera'; @endphp
        @include('partials.sidebar')
    <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
        <div class="w-full px-4 container-center">
            <h2 class="mb-4 text-2xl font-semibold">Cartelera Principal</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-gradient-to-br from-emerald-500 to-green-400 text-white rounded p-6 text-center card-dashboard shadow-sm flex flex-col items-center">
                    <i class="bi bi-check-circle-fill text-4xl mb-2"></i>
                    <h3 class="text-2xl font-bold">{{ $totalActivos }}</h3>
                    <p>Total de Activos</p>
                </div>
                <div class="bg-white rounded shadow-sm p-6 text-center flex flex-col items-center">
                    <i class="bi bi-people-fill text-4xl text-blue-600 mb-2"></i>
                    <h5 class="mb-2">Usuarios</h5>
                    <p class="text-gray-600">Total: {{ $totalUsuarios }}</p>
                </div>
                <div class="bg-white rounded shadow-sm p-6 text-center flex flex-col items-center">
                    <i class="bi bi-file-earmark-pdf-fill text-4xl text-yellow-600 mb-2"></i>
                    <h5 class="mb-2">Fichas PDF</h5>
                    <p class="text-gray-600">Total: {{ $totalFichasPdf }}</p>
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="bg-white rounded shadow border mb-6">
                <div class="px-4 py-2 border-b bg-gray-50">
                    <h5 class="mb-0">Accesos Rápidos</h5>
                </div>
                <div class="p-10">
                    @php
                        $count = 0;
                        if(auth('analyst')->user()->hasPermission('create_assets')) $count++;
                        if(auth('analyst')->user()->hasPermission('view_biblioteca')) $count++;
                        if(auth('analyst')->user()->hasPermission('view_reports')) $count++;
                        if(auth('analyst')->user()->hasPermission('manage_users')) $count++;
                        $gridClass = 'grid-cols-1';
                        if($count == 2) $gridClass = 'grid-cols-1 md:grid-cols-2';
                        elseif($count == 3) $gridClass = 'grid-cols-1 md:grid-cols-3';
                        elseif($count >= 4) $gridClass = 'grid-cols-1 md:grid-cols-4';
                    @endphp
                    <div class="grid {{ $gridClass }} gap-4">
                        @if(auth('analyst')->user()->hasPermission('create_assets'))
                        <a href="{{ url('ficha') }}" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded text-center transition-colors">
                            <i class="bi bi-plus-circle text-2xl mb-2 block"></i>
                            <span class="text-sm">Crear Ficha</span>
                        </a>
                        @endif
                        @if(auth('analyst')->user()->hasPermission('view_biblioteca'))
                        <a href="{{ url('library') }}" class="bg-green-600 hover:bg-green-700 text-white p-4 rounded text-center transition-colors">
                            <i class="bi bi-book-fill text-2xl mb-2 block"></i>
                            <span class="text-sm">Ver Fichas</span>
                        </a>
                        @endif
                        @if(auth('analyst')->user()->hasPermission('view_reports'))
                        <a href="{{ url('reportes') }}" class="bg-yellow-600 hover:bg-yellow-700 text-white p-4 rounded text-center transition-colors">
                            <i class="bi bi-file-earmark-bar-graph-fill text-2xl mb-2 block"></i>
                            <span class="text-sm">Reportes</span>
                        </a>
                        @endif
                        @if(auth('analyst')->user()->hasPermission('manage_users'))
                        <a href="{{ url('usuarios') }}" class="bg-purple-600 hover:bg-purple-700 text-white p-4 rounded text-center transition-colors">
                            <i class="bi bi-people-fill text-2xl mb-2 block"></i>
                            <span class="text-sm">Usuarios</span>
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Fichas Recientes -->
            <div class="bg-white rounded shadow border mb-6">
                <div class="px-4 py-2 border-b bg-gray-50">
                    <h5 class="mb-0">Fichas Recientes</h5>
                </div>
                <div class="p-4">
                    <div class="space-y-4">
                        @forelse($recentFichas ?? [] as $ficha)
                        <div class="flex items-center justify-between space-x-3">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-file-earmark-pdf text-red-600 text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm text-gray-900">{{ $ficha['formatted_filename'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $ficha['created_at'] }}</p>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <a href="{{ route('library.view', $ficha['file_name']) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md transition duration-200 text-xs">Ver</a>
                                <a href="{{ route('library.view', $ficha['file_name']) }}" target="_blank" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md transition duration-200 text-xs">Imprimir</a>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-gray-500">
                            <p>No hay fichas recientes</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>


        </div>
    </main>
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
