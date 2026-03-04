<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Inventario de Activos</title>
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
            padding: 15px;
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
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
            padding-top: 15px;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Inventario de Activos</h1>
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

    <table>
        <thead>
            <tr>
                <th>Etiqueta</th>
                <th>Serial</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Sistema Operativo</th>
                <th>N° Reporte</th>
                <th>Capacidad DD</th>
                <th>Memoria RAM</th>
                <th>Procesador</th>
                <th>MAC Address</th>
                <th>Estado</th>
                <th>Condición Física</th>
                <th>Zona</th>
                <th>Área</th>
                <th>Localidad</th>
                <th>Dirección</th>
                <th>Departamento</th>
                <th>Responsable</th>
                <th>Cédula</th>
                <th>Indicador</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $asset)
            <tr class="asset-row">
                <td>{{ $asset->etiqueta }}</td>
                <td>{{ $asset->serial }}</td>
                <td>{{ $asset->marca }}</td>
                <td>{{ $asset->modelo }}</td>
                <td>{{ $asset->so ?? '-' }}</td>
                <td>{{ $asset->numero_reporte ?? '-' }}</td>
                <td>{{ $asset->cap_dd ?? '-' }}</td>
                <td>{{ $asset->memoria_ram ?? '-' }}</td>
                <td>{{ $asset->procesador ?? '-' }}</td>
                <td>{{ $asset->mac_address ?? '-' }}</td>
                <td>{{ $asset->inventories->first()->estado ?? '-' }}</td>
                <td>{{ $asset->inventories->first()->condicion_fisica ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->zona ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->area ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->localidad ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->direccion ?? '-' }}</td>
                <td>{{ $asset?->responsibles?->first()?->departamento ?? '-' }}</td>
                <td>{{ $asset->responsibles->first()->nombre ?? '-' }}</td>
                <td>{{ $asset->responsibles->first()->cedula_identidad ?? '-' }}</td>
                <td>{{ $asset->responsibles->first()->indicador ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de activos: {{ $assets->count() }}</p>
    </div>
</body>
</html>
