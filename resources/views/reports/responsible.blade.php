<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Responsables</title>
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
        .department-section {
            margin-bottom: 30px;
        }
        .department-header {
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Responsables</h1>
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

    @foreach($responsibles as $department => $departmentResponsibles)
        <div class="department-section">
            <div class="department-header">
                Departamento: {{ $department ?: 'Sin Departamento Definido' }}
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Cédula</th>
                        <th>Indicador</th>
                        <th>Activo Etiqueta</th>
                        <th>Activo Serial</th>
                        <th>Marca</th>
                        <th>Modelo</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($departmentResponsibles as $responsible)
                    <tr class="responsible-row">
                        <td>{{ $responsible->nombre }}</td>
                        <td>{{ $responsible->cedula_identidad }}</td>
                        <td>{{ $responsible->indicador }}</td>
                        <td>{{ $responsible->asset->etiqueta }}</td>
                        <td>{{ $responsible->asset->serial }}</td>
                        <td>{{ $responsible->asset->marca }}</td>
                        <td>{{ $responsible->asset->modelo }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <div class="footer">
        <p>Reporte generado por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Total de responsables: {{ $responsibles->flatten()->count() }}</p>
    </div>
</body>
</html>
