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
        .input-group.error input, .input-group.error select, .input-group.error textarea {
            border-color: #ef4444;
            background-color: #fef2f2;
        }
        .input-group.error label {
            color: #dc2626;
            text-decoration: underline;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'crear'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
                    <div class="w-full px-4">
                        <h2 class="mb-4 text-2xl font-semibold">Crear Ficha de Activo</h2>

                        <!-- Buscador Minimalista -->
                        <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                            <h5 class="text-lg font-light text-gray-700 mb-4">Buscar Activo</h5>
                            <form method="GET" action="{{ route('crear.search') }}" class="flex flex-col md:flex-row gap-4 items-end">
                                <div class="flex-1">
                                    <label for="type" class="block text-sm font-medium text-gray-600 mb-1">Buscar por:</label>
                                    <select name="type" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="etiqueta" {{ request('type') == 'etiqueta' ? 'selected' : '' }}>Etiqueta</option>
                                        <option value="serial" {{ request('type') == 'serial' ? 'selected' : '' }}>Serial</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <label for="query" class="block text-sm font-medium text-gray-600 mb-1">Valor:</label>
                                    <input type="text" name="query" value="{{ request('query') }}" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ingrese etiqueta o serial">
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" id="createNewBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md transition duration-200">Crear Nueva</button>
                                    <button type="button" id="searchBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">Buscar</button>
                                </div>
                            </form>
                        </div>

                        <!-- Formulario de Ficha Minimalista -->
                        <form id="fichaForm" class="transition-opacity duration-500 ease-in-out" style="animation: fadeIn 0.5s ease-in-out forwards;">
                            <input type="hidden" id="search_type" value="{{ $type ?? '' }}">
                            @if(isset($isEdit) && $isEdit)
                                <input type="hidden" id="is_edit" value="1">
                                <input type="hidden" id="original_etiqueta" value="{{ $originalEtiqueta }}">
                            @endif
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                                <h5 class="text-2xl font-light text-gray-800 border-b border-gray-200 pb-4 mb-6">Datos del Activo</h5>

                                <div class="space-y-4">
                                    <!-- Identificación del activo -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Identificación del Activo
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                                <div class="input-group">
                                                    <label for="marca">Marca *</label>
                                                    <input type="text" id="marca" value="{{ $asset->marca ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="modelo">Modelo *</label>
                                                    <input type="text" id="modelo" value="{{ $asset->modelo ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="etiqueta">Etiqueta</label>
                                                    <input type="text" id="etiqueta" value="{{ $asset->etiqueta ?? '' }}" required>
                                                </div>
                                                <div class="input-group">
                                                    <label for="serial">Serial</label>
                                                    <input type="text" id="serial" value="{{ $asset->serial ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="so">S.O.</label>
                                                    <input type="text" id="so" value="{{ $asset->so ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="numero_reporte">Número de Reporte *</label>
                                                    <input type="text" id="numero_reporte" value="{{ $asset->numero_reporte ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="cap_dd">Cap. D.D.</label>
                                                    <input type="text" id="cap_dd" value="{{ $asset->cap_dd ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="memoria_ram">Memoria RAM</label>
                                                    <input type="text" id="memoria_ram" value="{{ $asset->memoria_ram ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="procesador">Procesador</label>
                                                    <input type="text" id="procesador" value="{{ $asset->procesador ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="mac_address">MAC Address</label>
                                                    <input type="text" id="mac_address" value="{{ $asset->mac_address ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Mantenimiento y soporte -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Mantenimiento y Soporte
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                                <div class="input-group">
                                                    <label for="tipo">Tipo *</label>
                                                    <select id="tipo">
                                                        <option value="">Seleccionar</option>
                                                        <option value="Logico" {{ ($asset->tipo ?? '') == 'Logico' ? 'selected' : '' }}>Logico</option>
                                                        <option value="Fisico" {{ ($asset->tipo ?? '') == 'Fisico' ? 'selected' : '' }}>Fisico</option>
                                                        <option value="Ambos" {{ ($asset->tipo ?? '') == 'Ambos' ? 'selected' : '' }}>Ambos</option>
                                                    </select>
                                                </div>
                                                <div class="input-group">
                                                    <label for="analista">Analista *</label>
                                                    <input type="text" id="analista" value="{{ $asset->analista ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="componentes_reemplazados">Componentes reemplazados</label>
                                                    <input type="text" id="componentes_reemplazados" value="{{ $asset->componentes_reemplazados ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="input-group">
                                                <label for="evaluacion">Evaluacion *</label>
                                                <textarea id="evaluacion" rows="3">{{ $asset->evaluacion ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Inventario y logística -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Inventario y Logística
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                                <div class="input-group">
                                                    <label for="condicion_fisica">Condición física *</label>
                                                    <select id="condicion_fisica">
                                                        <option value="">Seleccionar</option>
                                                        <option value="Nuevo" {{ ($asset->condicion_fisica ?? '') == 'Nuevo' ? 'selected' : '' }}>Nuevo</option>
                                                        <option value="Usado" {{ ($asset->condicion_fisica ?? '') == 'Usado' ? 'selected' : '' }}>Usado</option>
                                                    </select>
                                                </div>
                                                <div class="input-group">
                                                    <label for="estado">Estado *</label>
                                                    <select id="estado">
                                                        <option value="">Seleccionar</option>
                                                        <option value="Operativo" {{ ($asset->estado ?? '') == 'Operativo' ? 'selected' : '' }}>Operativo</option>
                                                        <option value="Dañado" {{ ($asset->estado ?? '') == 'Dañado' ? 'selected' : '' }}>Dañado</option>
                                                    </select>
                                                </div>
                                                <div class="input-group">
                                                    <label for="para">Para *</label>
                                                    <select id="para">
                                                        <option value="">Seleccionar</option>
                                                        <option value="Resguardo" {{ ($asset->para ?? '') == 'Resguardo' ? 'selected' : '' }}>Resguardo</option>
                                                        <option value="Repuesto" {{ ($asset->para ?? '') == 'Repuesto' ? 'selected' : '' }}>Repuesto</option>
                                                        <option value="Desincorporar" {{ ($asset->para ?? '') == 'Desincorporar' ? 'selected' : '' }}>Desincorporar</option>
                                                        <option value="Disponible" {{ ($asset->para ?? '') == 'Disponible' ? 'selected' : '' }}>Disponible</option>
                                                    </select>
                                                </div>
                                                <div class="input-group">
                                                    <label for="numero_reporte_inv">Número(s) de Reporte *</label>
                                                    <input type="text" id="numero_reporte_inv" value="{{ $asset->numero_reporte_inv ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Diagnóstico -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Diagnóstico
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="input-group">
                                                <label for="diagnostico">Diagnóstico</label>
                                                <textarea id="diagnostico" rows="3">{{ $asset->diagnostico ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Ubicación del Usuario -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Ubicación del Usuario
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                                <div class="input-group">
                                                    <label for="zona">Zona *</label>
                                                    <input type="text" id="zona" value="{{ $asset?->locations?->first()?->zona ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="area">Área *</label>
                                                    <input type="text" id="area" value="{{ $asset?->locations?->first()?->area ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="localidad">Localidad *</label>
                                                    <input type="text" id="localidad" value="{{ $asset?->locations?->first()?->localidad ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="direccion">Dirección *</label>
                                                    <input type="text" id="direccion" value="{{ $asset?->locations?->first()?->direccion ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Responsable -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Responsable
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                                <div class="input-group">
                                                    <label for="responsable_nombre">Nombre</label>
                                                    <input type="text" id="responsable_nombre" value="{{ $asset?->responsibles?->first()?->nombre ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="responsable_indicador">Indicador</label>
                                                    <input type="text" id="responsable_indicador" value="{{ $asset?->responsibles?->first()?->indicador ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="responsable_cedula">Cédula Identidad</label>
                                                    <input type="text" id="responsable_cedula" value="{{ $asset?->responsibles?->first()?->cedula_identidad ?? '' }}">
                                                </div>
                                                <div class="input-group">
                                                    <label for="responsable_departamento">Departamento</label>
                                                    <input type="text" id="responsable_departamento" value="{{ $asset?->responsibles?->first()?->departamento ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Equipo Solucionador -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Equipo Solucionador
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                                <div class="input-group">
                                                    <label for="equipo_solucionador_nombre">Nombre</label>
                                                    <input type="text" id="equipo_solucionador_nombre" value="{{ auth()->user() ? auth()->user()->nombre : '' }}" readonly>
                                                </div>
                                                <div class="input-group">
                                                    <label for="equipo_nombre">Indicador</label>
                                                    <input type="text" id="equipo_nombre" value="{{ auth()->user() ? auth()->user()->indicador : '' }}" readonly>
                                                </div>
                                                <div class="input-group">
                                                    <label for="equipo_firma">Firma</label>
                                                    <input type="text" id="equipo_firma" value="{{ $asset->equipo_firma ?? '' }}" readonly>
                                                </div>
                                                <div class="input-group">
                                                    <label for="gerencia">Gerencia</label>
                                                    <input type="text" id="gerencia" value="{{ auth()->user() ? auth()->user()->gerencia : '' }}" readonly>
                                                </div>
                                            </div>
                                            <div class="input-group mt-4">
                                                <label for="fecha_traslado">Fecha</label>
                                                <input type="date" id="fecha_traslado" value="{{ $asset->fecha_traslado ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Observación -->
                                    <div class="section">
                                        <h6 class="section-header text-lg font-semibold text-gray-700 cursor-pointer flex items-center justify-between p-4 bg-gray-50 rounded-md hover:bg-gray-100 transition">
                                            Observación
                                            <i class="bi bi-chevron-up toggle-icon"></i>
                                        </h6>
                                        <div class="section-content mt-4">
                                            <div class="input-group">
                                                <label for="observacion">Observación *</label>
                                                <textarea id="observacion" rows="3">{{ $asset->observacion ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botones -->
                                <div class="flex justify-end gap-4 pt-6 border-t border-gray-200">
                                    <button type="button" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-md transition duration-200" id="printBtn">Imprimir</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </main>
            </div>
        </div>
    </div>

    <script>
        // User data for autocomplete
        const userData = {
            nombre: '{{ auth()->user() ? auth()->user()->nombre : '' }}',
            indicador: '{{ auth()->user() ? auth()->user()->indicador : '' }}',
            gerencia: '{{ auth()->user() ? auth()->user()->gerencia : '' }}'
        };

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



        // Toggle sections
        const sectionHeaders = document.querySelectorAll('.section-header');
        sectionHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const content = this.nextElementSibling;
                const icon = this.querySelector('.toggle-icon');
                if (content.classList.contains('hidden')) {
                    content.classList.remove('hidden');
                    icon.classList.remove('bi-chevron-down');
                    icon.classList.add('bi-chevron-up');
                } else {
                    content.classList.add('hidden');
                    icon.classList.remove('bi-chevron-up');
                    icon.classList.add('bi-chevron-down');
                }
            });
        });

        // Create new button functionality
        document.getElementById('createNewBtn').addEventListener('click', function() {
            // Clear ficha form
            const inputs = document.querySelectorAll('#fichaForm input, #fichaForm select, #fichaForm textarea');
            inputs.forEach(input => {
                if (input.type === 'select-one') {
                    input.selectedIndex = 0; // Reset select to first option
                } else {
                    input.value = ''; // Clear input and textarea
                }
            });

            // Clear search form
            const searchForm = document.querySelector('form[action*="crear.search"]');
            if (searchForm) {
                const searchInputs = searchForm.querySelectorAll('input, select');
                searchInputs.forEach(input => {
                    if (input.type === 'select-one') {
                        input.selectedIndex = 0;
                    } else {
                        input.value = '';
                    }
                });
            }

            // Reset search type
            document.getElementById('search_type').value = '';

            // Repopulate Equipo Solucionador fields with user data
            document.getElementById('equipo_solucionador_nombre').value = userData.nombre;
            document.getElementById('equipo_nombre').value = userData.indicador;
            document.getElementById('gerencia').value = userData.gerencia;
        });

        // Search button functionality
        document.getElementById('searchBtn').addEventListener('click', function() {
            this.closest('form').submit();
        });





        document.getElementById('printBtn').addEventListener('click', function() {
            this.disabled = true;

            // Define required fields with their display names
            const requiredFields = [
                { id: 'marca', name: 'Marca' },
                { id: 'modelo', name: 'Modelo' },
                { id: 'numero_reporte', name: 'Número de Reporte' },
                { id: 'tipo', name: 'Tipo' },
                { id: 'analista', name: 'Analista' },
                { id: 'evaluacion', name: 'Evaluacion' },
                { id: 'condicion_fisica', name: 'Condición física' },
                { id: 'estado', name: 'Estado' },
                { id: 'para', name: 'Para' },
                { id: 'numero_reporte_inv', name: 'Número(s) de Reporte' },
                { id: 'zona', name: 'Zona' },
                { id: 'area', name: 'Área' },
                { id: 'localidad', name: 'Localidad' },
                { id: 'direccion', name: 'Dirección' },
                { id: 'observacion', name: 'Observación' }
            ];

            // Check for missing required fields
            const missingFields = [];
            requiredFields.forEach(field => {
                const element = document.getElementById(field.id);
                if (element && element.value.trim() === '') {
                    missingFields.push(field.name);
                }
            });

            // If there are missing fields, show error message and highlight fields
            if (missingFields.length > 0) {
                const errorMessage = 'Por favor complete los siguientes campos obligatorios:\n\n' + missingFields.join('\n');
                alert(errorMessage);

                // Clear previous error highlights
                document.querySelectorAll('.input-group.error').forEach(group => {
                    group.classList.remove('error');
                });

                // Highlight missing fields
                requiredFields.forEach(field => {
                    const element = document.getElementById(field.id);
                    if (element && element.value.trim() === '') {
                        const inputGroup = element.closest('.input-group');
                        if (inputGroup) {
                            inputGroup.classList.add('error');
                        }
                    }
                });

                document.getElementById('printBtn').disabled = false;
                return;
            }

            // Clear any previous error highlights when validation passes
            document.querySelectorAll('.input-group.error').forEach(group => {
                group.classList.remove('error');
            });

            const formData = new FormData();
            const inputs = document.querySelectorAll('#fichaForm input, #fichaForm select, #fichaForm textarea');
            inputs.forEach(input => {
                if (input.value.trim() !== '') {
                    formData.append(input.id, input.value);
                }
            });

            // Add edit flags if editing
            const isEdit = document.getElementById('is_edit');
            if (isEdit && isEdit.value === '1') {
                formData.append('is_edit', '1');
                const originalEtiqueta = document.getElementById('original_etiqueta');
                if (originalEtiqueta) {
                    formData.append('original_etiqueta', originalEtiqueta.value);
                }
            }

            // First save the data
            fetch('{{ route("ficha.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.errors) {
                    throw new Error('Errores de validación: ' + JSON.stringify(data.errors));
                } else if (data.success === false) {
                    throw new Error(data.error || 'Error al guardar la ficha');
                } else {
                    // After saving, print the ficha
                    return fetch('{{ route("ficha.print") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: formData
                    });
                }
            })
            .then(response => response.text())
            .then(html => {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(html);
                printWindow.document.close();
                printWindow.print();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al guardar e imprimir la ficha');
                document.getElementById('printBtn').disabled = false;
            });
        });






    </script>
</body>
</html>
