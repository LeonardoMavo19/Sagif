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
    <title>Reportes - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'reportes'; @endphp
        @include('partials.sidebar')
                <!-- MAIN -->
                <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
                    <div class="w-full px-4">
                        <h2 class="mb-4 text-2xl font-semibold">Reportes y Historial</h2>

                        <!-- Generar Reporte -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                            <h5 class="text-lg font-light text-gray-700 mb-4"><i class="bi bi-file-earmark-zip-fill mr-2"></i>Generar Reporte</h5>

                            <!-- Report Type Selection -->
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Reporte</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <input type="radio" id="responsible" name="reportType" value="responsible" checked>
                                        <label for="responsible" class="ml-2">Responsables</label>
                                    </div>
                                    <div>
                                        <input type="radio" id="maintenance" name="reportType" value="maintenance">
                                        <label for="maintenance" class="ml-2">Mantenimiento</label>
                                    </div>
                                </div>
                            </div>

                            <!-- Filters Section -->
                            <div id="filtersSection" class="mb-6">
                                <!-- Responsible Filters -->
                                <div id="responsibleFilters" class="filter-group">
                                    <h6 class="text-md font-medium text-gray-700 mb-3">Filtros de Responsables</h6>
                                    <div class="grid grid-cols-1 md:grid-cols-1 gap-4">
                                        <div class="input-group">
                                            <label for="departamento_responsible">Departamento</label>
                                            <input type="text" id="departamento_responsible" name="departamento" placeholder="Ej: IT">
                                        </div>
                                    </div>
                                </div>

                                <!-- Maintenance Filters -->
                                <div id="maintenanceFilters" class="filter-group hidden">
                                    <h6 class="text-md font-medium text-gray-700 mb-3">Filtros de Mantenimiento</h6>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="input-group">
                                            <label for="condicion_fisica">Condición Física</label>
                                            <select id="condicion_fisica" name="condicion_fisica">
                                                <option value="">Todas</option>
                                                <option value="nuevo">Nuevo</option>
                                                <option value="usado">Usado</option>
                                            </select>
                                        </div>
                                        <div class="input-group">
                                            <label for="estado">Estado</label>
                                            <select id="estado" name="estado">
                                                <option value="">Todos</option>
                                                <option value="operativo">Operativo</option>
                                                <option value="dañado">Dañado</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="button" id="generateReportBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">
                                    <i class="bi bi-download mr-2"></i>Generar y Descargar Reporte
                                </button>
                            </div>
                        </div>

                        <!-- Vista Previa del Reporte -->
                        <div id="previewSection" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 hidden">
                            <h5 class="text-lg font-light text-gray-700 mb-4"><i class="bi bi-eye mr-2"></i>Vista Previa del Reporte</h5>
                            <div class="border border-gray-300 p-4 rounded-md bg-gray-50">
                                <p class="text-sm text-gray-600">Vista previa del reporte seleccionado. Aquí se mostraría el contenido del reporte antes de descargarlo.</p>
                                <div class="mt-4">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Campo</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Valor</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Tipo de Reporte</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Inventario de Activos</td>
                                            </tr>
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">Fecha de Generación</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">2023-10-01</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>


                    </div>
                </main>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let reportGenerating = false;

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

        // Report type switching
        const reportTypeRadios = document.querySelectorAll('input[name="reportType"]');
        const filterGroups = document.querySelectorAll('.filter-group');

        reportTypeRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                // Hide all filter groups
                filterGroups.forEach(group => {
                    group.classList.add('hidden');
                });

                // Show the selected filter group
                const selectedType = this.value;
                const selectedFilter = document.getElementById(selectedType + 'Filters');
                if (selectedFilter) {
                    selectedFilter.classList.remove('hidden');
                }
            });
        });

        // Generate report function
        document.getElementById('generateReportBtn')?.addEventListener('click', function(){
            if (reportGenerating) return;
            reportGenerating = true;
            // Prevent multiple submissions
            if (this.disabled) return;
            this.disabled = true;
            this.innerHTML = 'Generando Reporte...';

            const selectedReportType = document.querySelector('input[name="reportType"]:checked').value;

            if (selectedReportType === 'responsible') {
                // Use AJAX for responsible report
                const formData = new FormData();
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('departamento', document.getElementById('departamento_responsible').value);

                fetch('{{ route("reportes.responsible") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al generar el reporte');
                    }
                    return response.blob();
                })
                .then(blob => {
                    // Create download link
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'reporte_responsables_' + new Date().toISOString().slice(0, 19).replace(/:/g, '-') + '.pdf';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                    document.body.removeChild(a);

                    // Reset button
                    reportGenerating = false;
                    this.disabled = false;
                    this.innerHTML = '<i class="bi bi-download mr-2"></i>Generar y Descargar Reporte';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al generar el reporte. Por favor, inténtalo de nuevo.');
                    // Reset button
                    reportGenerating = false;
                    this.disabled = false;
                    this.textContent = '<i class="bi bi-download mr-2"></i>Generar y Descargar Reporte';
                });
            } else if (selectedReportType === 'maintenance') {
                // Use form submission for maintenance report
                const formData = new FormData();

                // Collect filter data based on report type
                if (selectedReportType === 'maintenance') {
                    formData.append('condicion_fisica', document.getElementById('condicion_fisica').value);
                    formData.append('estado', document.getElementById('estado').value);
                }

                // Create and submit form
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("reportes.maintenance") }}';
                form.style.display = 'none';

                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add form data
                for (let [key, value] of formData.entries()) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = value;
                    form.appendChild(input);
                }

                document.body.appendChild(form);
                form.submit();

                // Reset button (since form submission will reload the page, this might not execute)
                setTimeout(() => {
                    reportGenerating = false;
                    this.disabled = false;
                    this.innerHTML = '<i class="bi bi-download mr-2"></i>Generar y Descargar Reporte';
                }, 1000);
            }
        });



        function getReportTypeName(type) {
            const names = {
                'responsible': 'Responsables',
                'maintenance': 'Mantenimiento'
            };
            return names[type] || type;
        }


    </script>
</body>
</html>
