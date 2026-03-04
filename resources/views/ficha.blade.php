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
    <title>SAGIF - Ver Ficha</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'biblioteca'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <h2 class="mb-4 text-2xl font-semibold">Ver Ficha de Activo</h2>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h5 class="text-lg font-light text-gray-700 mb-4">Detalles de la Ficha</h5>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="form-section">
                            <h6>Información Básica</h6>
                            <div class="input-group">
                                <label>Marca</label>
                                <input type="text" value="{{ $assetFile->asset->brand ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Modelo</label>
                                <input type="text" value="{{ $assetFile->asset->model ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Etiqueta</label>
                                <input type="text" value="{{ $assetFile->asset->tag ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Serial</label>
                                <input type="text" value="{{ $assetFile->asset->serial_number ?? '' }}" readonly>
                            </div>
                        </div>

                        <div class="form-section">
                            <h6>Especificaciones Técnicas</h6>
                            <div class="input-group">
                                <label>Sistema Operativo</label>
                                <input type="text" value="{{ $assetFile->asset->operating_system ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Capacidad Disco Duro</label>
                                <input type="text" value="{{ $assetFile->asset->hard_drive_capacity ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Memoria RAM</label>
                                <input type="text" value="{{ $assetFile->asset->ram_memory ?? '' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Procesador</label>
                                <input type="text" value="{{ $assetFile->asset->processor ?? '' }}" readonly>
                            </div>
                        </div>

                        <div class="form-section">
                            <h6>Información de Creación</h6>
                            <div class="input-group">
                                <label>Creado por</label>
                                <input type="text" value="{{ $assetFile->creator->name ?? 'N/A' }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Fecha de Creación</label>
                                <input type="text" value="{{ $assetFile->created_at->format('Y-m-d H:i:s') }}" readonly>
                            </div>
                            <div class="input-group">
                                <label>Tamaño del Archivo</label>
                                <input type="text" value="{{ number_format($assetFile->file_size / 1024, 2) }} KB" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex gap-4">
                        <a href="{{ route('biblioteca.download', $assetFile->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">Descargar PDF</a>
                        <a href="{{ route('biblioteca.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition duration-200">Volver a Biblioteca</a>
                    </div>
                </div>
            </div>
        </main>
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
