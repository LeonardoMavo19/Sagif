<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes Guardados</title>
    <link href="{{ asset('build/assets/app-04f22311.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased text-gray-900">
    <div class="w-full p-0">
        @include('partials.header')
        @php $activePage = 'reportes'; @endphp
        @include('partials.sidebar')
        <main class="main-content" style="margin-left: 16.666%; padding-top: 17vh;">
            <div class="w-full px-4">
                <h2 class="mb-4 text-2xl font-semibold">Reportes Guardados</h2>
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h5 class="text-lg font-light text-gray-700 mb-4">Lista de Reportes en storage/app/reports/</h5>
                    @if($reports)
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tamaño</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Última Modificación</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($reports as $report)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $report['name'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($report['size'] / 1024, 2) }} KB</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ date('d/m/Y H:i:s', $report['last_modified']) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <a href="{{ route('library.download', ['filename' => $report['name']]) }}" class="text-indigo-600 hover:text-indigo-900">Descargar</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">No hay reportes guardados.</p>
                    @endif
                </div>
            </div>
        </main>
    </div>
</body>
</html></content>
<parameter name="filePath">c:\xampp\htdocs\sagif-laravel\resources\views\reports\list.blade.php