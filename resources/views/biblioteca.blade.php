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
    </style>
    <title>SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'biblioteca'; @endphp
        @include('partials.sidebar')
        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
                    <div class="w-full pl-8 pr-4">
                        <h2 class="mb-4 text-2xl font-semibold">Biblioteca de Ficha de Activo</h2>

                        <!-- Buscador Minimalista -->
                        <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h5 class="text-lg font-light text-gray-700 mb-4">Buscar Activo</h5>
                            <div class="flex flex-col md:flex-row gap-4 items-end">
                                <div class="flex-1">
                                    <label for="searchType" class="block text-sm font-medium text-gray-600 mb-1">Buscar por:</label>
                                    <select class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" id="searchType">
                                        <option value="etiqueta">Etiqueta</option>
                                        <option value="serial">Serial</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <label for="searchValue" class="block text-sm font-medium text-gray-600 mb-1">Valor:</label>
                                    <input type="text" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" id="searchValue" placeholder="Ingrese etiqueta o serial">
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200" id="searchBtn">Buscar</button>
                                </div>
                            </div>
                        </div>

                        <!-- Formulario de búsqueda oculto -->
                        <form id="searchForm" method="POST" action="{{ route('biblioteca.search') }}" style="display: none;">
                            @csrf
                            <input type="hidden" name="search_type" id="hiddenSearchType">
                            <input type="hidden" name="search_value" id="hiddenSearchValue">
                        </form>

                        <!-- Lista de Fichas -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            @forelse($assetFiles as $assetFile)
                            <div class="mb-4 p-4 border border-gray-200 rounded-md">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-gray-900">{{ $assetFile->file_name }}</span>
                                    <div class="space-x-2">
                                        <a href="{{ route('biblioteca.view', $assetFile->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md transition duration-200 text-sm">Ver</a>
                                        <a href="{{ route('biblioteca.download', $assetFile->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded-md transition duration-200 text-sm">Descargar</a>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center text-gray-500">
                                <p>No hay fichas disponibles</p>
                            </div>
                            @endforelse

                            @if($assetFiles->hasPages())
                            <div class="mt-4">
                                {{ $assetFiles->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Scripts copiados desde el original (simplificados)
        const submenuContainers = document.querySelectorAll('.has-submenu');
        submenuContainers.forEach(submenuContainer => {
            const submenu = submenuContainer.lastElementChild;
            const a = submenuContainer.querySelector('a');
            const flecha = submenuContainer.querySelector('.submenu-icon');
            if (!a) return;
            a.addEventListener('click', function(e){
                e.preventDefault();
                if (!submenu) return;
                if (submenu.classList.contains('hidden')) {
                    submenu.classList.remove('hidden');
                    flecha?.classList.remove('bi-chevron-down');
                    flecha?.classList.add('bi-chevron-up');
                } else {
                    submenu.classList.add('hidden');
                    flecha?.classList.remove('bi-chevron-up');
                    flecha?.classList.add('bi-chevron-down');
                }
            });
        });
    </script>
</body>
</html>
