<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Programa de Mantenimiento - SAGIF</title>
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
            color: #dc2626;
        }
        .header p {
            margin: 5px 0;
            font-size: 14px;
        }
        .priority-high {
            background-color: #fef2f2;
            border-left: 4px solid #dc2626;
        }
        .priority-medium {
            background-color: #fef3c7;
            border-left: 4px solid #d97706;
        }
        .priority-low {
            background-color: #f0fdf4;
            border-left: 4px solid #16a34a;
        }
        .asset-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .asset-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .asset-title {
            font-size: 16px;
            font-weight: bold;
            color: #2563eb;
            margin: 0;
        }
        .priority-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .asset-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 10px;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        .detail-label {
            font-size: 10px;
            color: #666;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .detail-value {
            font-size: 12px;
        }
        .maintenance-notes {
            background: #f9f9f9;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        .maintenance-notes h4 {
            margin: 0 0 8px 0;
            font-size: 12px;
            color: #dc2626;
        }
        .maintenance-notes p {
            margin: 0;
            font-size: 11px;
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
        .summary {
            background: #fee2e2;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #dc2626;
        }
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 16px;
            color: #dc2626;
        }
        .summary p {
            margin: 5px 0;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN DE ACTIVOS FIJOS</h1>
        <p><strong>Reporte: Programa de Mantenimiento</strong></p>
        <p>Generado el: {{ $generated_at->format('d/m/Y H:i:s') }}</p>
        <p>Por: {{ $generated_by }}</p>
    </div>

    @if(!empty($filters))
    <div class="filters">
        <h4>Filtros Aplicados:</h4>
        @if(!empty($filters['condicion_fisica']))<p><strong>Condición Física:</strong> {{ $filters['condicion_fisica'] }}</p>@endif
        @if(!empty($filters['estado']))<p><strong>Estado:</strong> {{ $filters['estado'] }}</p>@endif
    </div>
    @endif

    <div class="summary">
        <h4>Activos que Requieren Mantenimiento</h4>
        <p><strong>Total de Activos Prioritarios:</strong> {{ $assets->count() }}</p>
        <p><strong>Prioridad Alta:</strong> {{ $assets->where('condicion_fisica', 'Malo')->count() }}</p>
        <p><strong>Prioridad Media:</strong> {{ $assets->where('condicion_fisica', 'Regular')->count() }}</p>
        <p><strong>Prioridad Baja:</strong> {{ $assets->where('condicion_fisica', 'Bueno')->where('estado', 'operativo')->count() }}</p>
    </div>

    @foreach($assets as $asset)
    <div class="asset-card {{ $asset->condicion_fisica == 'Malo' ? 'priority-high' : ($asset->condicion_fisica == 'Regular' ? 'priority-medium' : 'priority-low') }}">
        <div class="asset-header">
            <h3 class="asset-title">{{ $asset->etiqueta }} - {{ $asset->marca }} {{ $asset->modelo }}</h3>
            <span class="priority-badge" style="background-color: {{ $asset->condicion_fisica == 'Malo' ? '#dc2626' : ($asset->condicion_fisica == 'Regular' ? '#d97706' : '#16a34a') }}; color: white;">
                {{ $asset->condicion_fisica == 'Malo' ? 'Alta' : ($asset->condicion_fisica == 'Regular' ? 'Media' : 'Baja') }}
            </span>
        </div>

        <div class="asset-details">
            <div class="detail-item">
                <span class="detail-label">Serial</span>
                <span class="detail-value">{{ $asset->serial }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Estado</span>
                <span class="detail-value">{{ $asset->estado }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Zona</span>
                <span class="detail-value">{{ $asset->locations->first()->zona ?? 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Área</span>
                <span class="detail-value">{{ $asset->locations->first()->area ?? 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Responsable</span>
                <span class="detail-value">{{ $asset->responsibles->first()->nombre ?? 'N/A' }}</span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Analista</span>
                <span class="detail-value">{{ $asset->analyst->nombre ?? 'N/A' }}</span>
            </div>
        </div>

        <div class="maintenance-notes">
            <h4>Recomendaciones de Mantenimiento</h4>
            <p>
                @if($asset->condicion_fisica == 'Malo')
                    <strong>Urgente:</strong> Este activo requiere mantenimiento inmediato. Revisar componentes críticos y reemplazar si es necesario.
                @elseif($asset->condicion_fisica == 'Regular')
                    <strong>Programado:</strong> Realizar mantenimiento preventivo en las próximas semanas. Verificar funcionamiento general.
                @else
                    <strong>Preventivo:</strong> Programar mantenimiento rutinario para mantener el óptimo funcionamiento.
                @endif
            </p>
        </div>
    </div>
    @endforeach

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Este reporte identifica activos que requieren atención de mantenimiento basada en su condición física actual.</p>
    </div>
</body>
</html>
