<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Estado de Activos</title>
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
        .summary-section {
            margin-bottom: 30px;
        }
        .summary-header {
            background: #e5e7eb;
            padding: 10px;
            margin-bottom: 15px;
            font-weight: bold;
        }
        .summary-table {
            margin-bottom: 20px;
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
        .status-summary {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
        .status-card {
            background: #f8fafc;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            flex: 1;
            margin: 0 5px;
        }
        .status-card h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #374151;
        }
        .status-card .count {
            font-size: 24px;
            font-weight: bold;
            color: #2563eb;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Estado de Activos</h1>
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

    <!-- Summary Section -->
    <div class="summary-section">
        <div class="summary-header">Resumen por Estado y Condición Física</div>

        @if(isset($statusSummary) && $statusSummary->isNotEmpty())
        <div class="status-summary">
            @foreach($statusSummary as $estado => $conditions)
                <div class="status-card">
                    <h4>{{ ucfirst($estado) }}</h4>
                    <div class="count">{{ $conditions->count() }}</div>
                    <div style="font-size: 10px; margin-top: 5px;">
                        @foreach($conditions as $condition => $assets)
                            {{ ucfirst($condition) }}: {{ $assets->count() }}<br>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <table class="summary-table">
            <thead>
                <tr>
                    <th>Estado</th>
                    <th>Condición Física</th>
                    <th>Cantidad</th>
                    <th>Porcentaje</th>
                </tr>
            </thead>
            <tbody>
                @php $totalAssets = $assets->count(); @endphp
                @if(isset($statusSummary))
                @foreach($statusSummary as $estado => $conditions)
                    @foreach($conditions as $condition => $statusAssets)
                    <tr class="asset-row">
                        <td>{{ ucfirst($estado) }}</td>
                        <td>{{ ucfirst($condition) }}</td>
                        <td>{{ $statusAssets->count() }}</td>
                        <td>{{ $totalAssets > 0 ? round(($statusAssets->count() / $totalAssets) * 100, 1) : 0 }}%</td>
                    </tr>
                    @endforeach
                @endforeach
                @endif
            </tbody>
        </table>
    </div>

    <!-- Detailed Assets Table -->
    <div class="summary-header">Detalle de Activos</div>
    <table>
        <thead>
            <tr>
                <th>Etiqueta</th>
                <th>Serial</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Condición Física</th>
                <th>Número de Reporte</th>
                <th>Para</th>
                <th>Zona</th>
                <th>Departamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $asset)
            <tr class="asset-row">
                <td>{{ $asset->etiqueta }}</td>
                <td>{{ $asset->serial }}</td>
                <td>{{ $asset->marca }}</td>
                <td>{{ $asset->modelo }}</td>
                <td>{{ $asset->estado }}</td>
                <td>{{ $asset->inventories->first()->condicion_fisica ?? '-' }}</td>
                <td>{{ $asset->inventories->first()->numero_reporte ?? '-' }}</td>
                <td>{{ $asset->inventories->first()->para ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->zona ?? '-' }}</td>
                <td>{{ $asset?->locations?->first()?->departamento ?? '-' }}</td>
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
