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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Biblioteca - SAGIF</title>
    <script>
        function printPDF(url) {
            // Open PDF in new window
            const printWindow = window.open(url, '_blank');
            // Wait for PDF to load then print
            printWindow.onload = function() {
                printWindow.print();
            };
        }
    </script>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'biblioteca'; @endphp
        @include('partials.sidebar')

        <!-- MAIN -->
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <h2 class="mb-4 text-2xl font-semibold">Biblioteca de Fichas</h2>

                <!-- Buscador -->
                <div class="mb-6 bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h5 class="text-lg font-light text-gray-700 mb-4">Buscar Fichas</h5>
                    <form method="GET" action="{{ route('library.index') }}" class="flex flex-col md:flex-row gap-4 items-end">
                        <div class="flex-1">
                            <label for="search" class="block text-sm font-medium text-gray-600 mb-1">Buscar por etiqueta o serial:</label>
                            <input type="text" name="search" value="{{ $search }}" class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ingrese etiqueta o serial">
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">Buscar</button>
                            <a href="{{ route('library.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition duration-200">Limpiar</a>
                        </div>
                    </form>
                </div>

                <!-- Lista de PDFs -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h5 class="text-2xl font-light text-gray-800 border-b border-gray-200 pb-4 mb-6">Fichas Disponibles</h5>

                    @if($pdfs->isEmpty())
                        <p class="text-gray-500">No se encontraron fichas.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($pdfs as $pdf)
                                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition">
                                    <h6 class="font-semibold text-lg mb-2">{{ $pdf['name'] }}</h6>
                                    <p class="text-sm text-gray-600 mb-2">Tamaño: {{ number_format($pdf['size'] / 1024, 2) }} KB</p>
                                    <p class="text-sm text-gray-600 mb-4">Modificado: {{ date('d/m/Y H:i', $pdf['last_modified']) }}</p>
                                    <div class="flex gap-2">
                                        <a href="{{ route('library.view', $pdf['filename']) }}" target="_blank" class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm transition">Ver</a>
                                        <button onclick="printPDF('{{ route('library.view', $pdf['filename']) }}')" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition">Imprimir</button>
                                        <a href="{{ route('crear.index') }}?edit={{ pathinfo($pdf['filename'], PATHINFO_FILENAME) }}" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm transition">Editar</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html>
