<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ubicación de Activos</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .filters {
            margin-bottom: 20px;
            background: #f8fafc;
            padding: 15px;
            border-radius: 5px;
        }
        .filters h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #374151;
        }
        .filters p {
            margin: 3px 0;
            font-size: 11px;
        }
        .location-section {
            margin-bottom: 30px;
        }
        .location-header {
            background: #e5e7eb;
            padding: 10px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f8fafc;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        .asset-row:nth-child(even) {
            background-color: #f9fafb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Ubicación de Activos</h1>
        <p><strong>Fecha de Generación:</strong> {{ $generated_at->format('d/m/Y H:i:s') }}</p>
        <p><strong>Generado por:</strong> {{ $generated_by }}</p>
    </div>

    @if(!empty($filters) && collect($filters)->filter()->isNotEmpty())
    <div class="filters">
        <h3>Filtros Aplicados:</h3>
        @foreach($filters as $key => $value)
            @if(!empty($value))
                <p><strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong> {{ $value }}</p>
            @endif
        @endforeach
    </div>
    @endif

    @foreach($locations as $zona => $areas)
        <div class="location-section">
            <div class="location-header">
                Zona: {{ $zona ?: 'Sin Zona Definida' }}
            </div>

            @foreach($areas as $area => $locationAssets)
                <h4 style="margin: 15px 0 10px 0; color: #374151;">Área: {{ $area ?: 'Sin Área Definida' }}</h4>

                <table>
                    <thead>
                        <tr>
                            <th>Etiqueta</th>
                            <th>Serial</th>
                            <th>Marca</th>
                            <th>Modelo</th>
                            <th>Localidad</th>
                            <th>Dirección</th>
                            <th>Indicador</th>
                            <th>Departamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($locationAssets as $location)
                        <tr class="asset-row">
                            <td>{{ $location->asset->etiqueta }}</td>
                            <td>{{ $location->asset->serial }}</td>
                            <td>{{ $location->asset->marca }}</td>
                            <td>{{ $location->asset->modelo }}</td>
                            <td>{{ $location->localidad }}</td>
                            <td>{{ $location->direccion }}</td>
                            <td>{{ $location->indicador }}</td>
                            <td>{{ $location->departamento }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endforeach
        </div>
    @endforeach

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de ubicaciones: {{ $locations->flatten(2)->count() }}</p>
    </div>
</body>
</html>
