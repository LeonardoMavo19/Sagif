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
        .report-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1.5rem;
            transition: all 0.2s;
            cursor: pointer;
        }
        .report-card:hover {
            border-color: #3b82f6;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .report-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .report-icon.blue { background: #dbeafe; color: #2563eb; }
        .report-icon.green { background: #dcfce7; color: #16a34a; }
        .report-icon.red { background: #fee2e2; color: #dc2626; }
    </style>
    <title>Reportes - SAGIF</title>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'reportes'; @endphp
        @include('partials.sidebar')
    <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
        <div class="w-full px-4 container-center">
            <h2 class="mb-4 text-2xl font-semibold">Módulo de Reportes</h2>
            <p class="mb-6 text-gray-600">Selecciona el tipo de reporte que deseas generar. Los reportes se generarán en formato PDF y se guardarán automáticamente en el sistema.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Resumen de Activos -->
                <div class="report-card" onclick="showReportForm('assets-summary')">
                    <div class="report-icon blue">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Resumen de Activos</h3>
                    <p class="text-sm text-gray-600 mb-3">Estadísticas completas y resumen detallado de todos los activos registrados en el sistema.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="bi bi-file-earmark-pdf mr-1"></i>
                        PDF Automático
                    </div>
                </div>

                <!-- Activos por Responsable -->
                <div class="report-card" onclick="showReportForm('assets-by-responsible')">
                    <div class="report-icon green">
                        <i class="bi bi-people"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Activos por Responsable</h3>
                    <p class="text-sm text-gray-600 mb-3">Organiza y muestra los activos agrupados por persona responsable asignada.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="bi bi-file-earmark-pdf mr-1"></i>
                        PDF Automático
                    </div>
                </div>

                <!-- Programa de Mantenimiento -->
                <div class="report-card" onclick="showReportForm('maintenance-schedule')">
                    <div class="report-icon red">
                        <i class="bi bi-tools"></i>
                    </div>
                    <h3 class="text-lg font-semibold mb-2">Programa de Mantenimiento</h3>
                    <p class="text-sm text-gray-600 mb-3">Identifica activos que requieren mantenimiento basado en su condición física.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <i class="bi bi-file-earmark-pdf mr-1"></i>
                        PDF Automático
                    </div>
                </div>
            </div>

            <!-- Formulario Resumen de Activos -->
            <div id="assets-summary-form" class="form-section" style="display: none;">
                <h6><i class="bi bi-bar-chart-line text-blue-600 mr-2"></i>Generar Resumen de Activos</h6>
                <form action="{{ route('reportes.assets-summary') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="input-group">
                            <label for="marca">Marca</label>
                            <input type="text" id="marca" name="marca" placeholder="Filtrar por marca">
                        </div>
                        <div class="input-group">
                            <label for="estado">Estado</label>
                            <select id="estado" name="estado">
                                <option value="">Todos los estados</option>
                                <option value="Operativo">Operativo</option>
                                <option value="Dañado">Dañado</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label for="zona">Zona</label>
                            <input type="text" id="zona" name="zona" placeholder="Filtrar por zona">
                        </div>
                        <div class="input-group">
                            <label for="departamento">Departamento</label>
                            <input type="text" id="departamento" name="departamento" placeholder="Filtrar por departamento">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md transition duration-200">
                            <i class="bi bi-file-earmark-pdf mr-2"></i>Generar Reporte PDF
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulario Activos por Responsable -->
            <div id="assets-by-responsible-form" class="form-section" style="display: none;">
                <h6><i class="bi bi-people text-green-600 mr-2"></i>Generar Activos por Responsable</h6>
                <form action="{{ route('reportes.assets-by-responsible') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="input-group">
                            <label for="departamento_resp">Departamento</label>
                            <input type="text" id="departamento_resp" name="departamento" placeholder="Filtrar por departamento del responsable">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-md transition duration-200">
                            <i class="bi bi-file-earmark-pdf mr-2"></i>Generar Reporte PDF
                        </button>
                    </div>
                </form>
            </div>

            <!-- Formulario Programa de Mantenimiento -->
            <div id="maintenance-schedule-form" class="form-section" style="display: none;">
                <h6><i class="bi bi-tools text-red-600 mr-2"></i>Generar Programa de Mantenimiento</h6>
                <form action="{{ route('reportes.maintenance-schedule') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="input-group">
                            <label for="condicion_fisica">Condición Física</label>
                            <select id="condicion_fisica" name="condicion_fisica">
                                <option value="">Todas las condiciones</option>
                                <option value="Nuevo">Nuevo</option>
                                <option value="Usado">Usado</option>
                            </select>
                        </div>
                         <div class="input-group">
                            <label for="estado">Estado</label>
                            <select id="estado" name="estado">
                                <option value="">Todos los estados</option>
                                <option value="Operativo">Operativo</option>
                                <option value="Dañado">Dañado</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-md transition duration-200">
                            <i class="bi bi-file-earmark-pdf mr-2"></i>Generar Reporte PDF
                        </button>
                    </div>
                </form>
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

        // Función para mostrar formularios de reportes
        function showReportForm(reportType) {
            // Ocultar todos los formularios
            const forms = document.querySelectorAll('[id$="-form"]');
            forms.forEach(form => form.style.display = 'none');

            // Mostrar el formulario seleccionado
            const selectedForm = document.getElementById(reportType + '-form');
            if (selectedForm) {
                selectedForm.style.display = 'block';
                selectedForm.scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html>
