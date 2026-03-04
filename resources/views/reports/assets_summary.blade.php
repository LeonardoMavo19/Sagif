<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Activos - SAGIF</title>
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
            color: #2563eb;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            background: #f9f9f9;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #2563eb;
        }
        .stat-card p {
            margin: 5px 0;
            font-size: 12px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .filters {
            background: #f0f0f0;
            padding: 15px;
            border-radius: 8px;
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
            border-top: 1px solid #ddd;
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
        <p><strong>Reporte: Resumen de Activos</strong></p>
        <p>Generado el: {{ $generated_at->format('d/m/Y H:i:s') }}</p>
        <p>Por: {{ $generated_by }}</p>
    </div>

    @if(!empty($filters))
    <div class="filters">
        <h4>Filtros Aplicados:</h4>
        @if(!empty($filters['marca']))<p><strong>Marca:</strong> {{ $filters['marca'] }}</p>@endif
        @if(!empty($filters['estado']))<p><strong>Estado:</strong> {{ $filters['estado'] }}</p>@endif
        @if(!empty($filters['zona']))<p><strong>Zona:</strong> {{ $filters['zona'] }}</p>@endif
        @if(!empty($filters['departamento']))<p><strong>Departamento:</strong> {{ $filters['departamento'] }}</p>@endif
    </div>
    @endif

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total de Activos</h3>
            <p style="font-size: 24px; font-weight: bold; color: #2563eb;">{{ $stats['total_assets'] }}</p>
        </div>

        <div class="stat-card">
            <h3>Activos por Estado</h3>
            @foreach($stats['by_status'] as $status => $count)
            <p><strong>{{ $status ?? 'Sin estado' }}:</strong> {{ $count }}</p>
            @endforeach
        </div>

        <div class="stat-card">
            <h3>Activos por Condición</h3>
            @foreach($stats['by_condition'] as $condition => $count)
            <p><strong>{{ $condition ?? 'Sin condición' }}:</strong> {{ $count }}</p>
            @endforeach
        </div>

        <div class="stat-card">
            <h3>Activos por Zona</h3>
            @foreach($stats['by_zone']->take(5) as $zone => $count)
            <p><strong>{{ $zone }}:</strong> {{ $count }}</p>
            @endforeach
        </div>
    </div>

    <h3 style="margin-bottom: 15px;">Detalle de Activos</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Etiqueta</th>
                <th>Serial</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Estado</th>
                <th>Condición</th>
                <th>Zona</th>
                <th>Departamento</th>
                <th>Responsable</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $asset)
            <tr>
                <td>{{ $asset->etiqueta }}</td>
                <td>{{ $asset->serial }}</td>
                <td>{{ $asset->marca }}</td>
                <td>{{ $asset->modelo }}</td>
                <td>{{ $asset->estado }}</td>
                <td>{{ $asset->condicion_fisica }}</td>
                <td>{{ $asset->locations->first()->zona ?? 'N/A' }}</td>
                <td>{{ $asset->locations->first()->departamento ?? 'N/A' }}</td>
                <td>{{ $asset->responsibles->first()->nombre ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
