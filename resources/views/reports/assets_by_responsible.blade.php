<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activos por Responsable - SAGIF</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            font-size: 24px;
            margin: 0;
            color: #16a34a;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .responsible-section {
            margin-bottom: 30px;
        }
        .responsible-header {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }
        .responsible-name {
            font-size: 18px;
            font-weight: bold;
            color: #0f766e;
            margin: 0;
        }
        .responsible-info {
            font-size: 12px;
            color: #666;
            margin: 5px 0 0 0;
        }
        .assets-table {
            width: 100%;
            border-collapse: collapse;
        }
        .assets-table th, .assets-table td {
            padding: 8px;
            text-align: left;
        }
        .assets-table th {
            background-color: #f9f9f9;
            font-weight: bold;
            font-size: 11px;
        }
        .assets-table td {
            font-size: 11px;
        }
        .asset-row:nth-child(even) {
            background-color: #f9f9f9;
        }
        .summary {
            padding: 15px;
            margin-bottom: 20px;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #16a34a;
        }
        .summary p {
            margin: 5px 0;
            font-size: 12px;
        }
        .filters {
            padding: 15px;
            margin-bottom: 20px;
        }
        .filters h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        .filters p {
            margin: 5px 0;
            font-size: 11px;
        }
        .footer {
            text-align: center;
            padding-top: 20px;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN DE ACTIVOS FIJOS</h1>
        <p><strong>Reporte: Activos por Responsable</strong></p>
        <p>Generado el: {{ $generated_at->format('d/m/Y H:i:s') }}</p>
        <p>Por: {{ $generated_by }}</p>
    </div>

    @if(!empty($filters))
    <div class="filters">
        <h4>Filtros Aplicados:</h4>
        @if(!empty($filters['departamento']))<p><strong>Departamento:</strong> {{ $filters['departamento'] }}</p>@endif
    </div>
    @endif

    <div class="summary">
        <h4>Resumen General</h4>
        <p><strong>Total de Responsables:</strong> {{ $groupedAssets->count() }}</p>
        <p><strong>Total de Activos Asignados:</strong> {{ $totalAssets }}</p>
        <p><strong>Promedio de Activos por Responsable:</strong> {{ $groupedAssets->count() > 0 ? round($totalAssets / $groupedAssets->count(), 1) : 0 }}</p>
    </div>

    @foreach($groupedAssets as $responsibleName => $assets)
    <div class="responsible-section">
        <div class="responsible-header">
            <h3 class="responsible-name">{{ $responsibleName }}</h3>
            <p class="responsible-info">
                <strong>{{ $assets->count() }} activo{{ $assets->count() !== 1 ? 's' : '' }} asignado{{ $assets->count() !== 1 ? 's' : '' }}</strong>
                @if($assets->first() && $assets->first()->responsibles->first())
                    | Departamento: {{ $assets->first()->responsibles->first()->departamento ?? 'N/A' }}
                    | Indicador: {{ $assets->first()->responsibles->first()->indicador ?? 'N/A' }}
                @endif
            </p>
        </div>

        <table class="assets-table">
            <thead>
                <tr>
                    <th>Etiqueta</th>
                    <th>Serial</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Zona</th>
                    <th>Área</th>
                    <th>Analista</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assets as $asset)
                <tr class="asset-row">
                    <td>{{ $asset->etiqueta }}</td>
                    <td>{{ $asset->serial }}</td>
                    <td>{{ $asset->marca }}</td>
                    <td>{{ $asset->modelo }}</td>
                    <td>{{ $asset->locations->first()->zona ?? 'N/A' }}</td>
                    <td>{{ $asset->locations->first()->area ?? 'N/A' }}</td>
                    <td>{{ $asset->analyst->nombre ?? 'N/A' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(!$loop->last)
    <div class="page-break"></div>
    @endif
    @endforeach

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Este reporte organiza los activos por persona responsable para facilitar la gestión y seguimiento.</p>
    </div>
</body>
</html>
