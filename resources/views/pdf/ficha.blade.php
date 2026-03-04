<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha de Activo - {{ $data['etiqueta'] ?? 'SIN ETIQUETA' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
            font-weight: bold;
        }
        .section {
            margin-bottom: 15px;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .section h2 {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 10px 0;
            background-color: #f0f0f0;
            padding: 5px;
            border-bottom: 1px solid #ccc;
        }
        .field-row {
            display: table;
            width: 100%;
            margin-bottom: 5px;
        }
        .field-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            padding: 2px 5px;
            vertical-align: top;
        }
        .field-value {
            display: table-cell;
            width: 70%;
            padding: 2px 5px;
            border-bottom: 1px solid #eee;
        }
        .grid-2 {
            display: table;
            width: 100%;
        }
        .grid-2 .field-row {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .grid-3 {
            display: table;
            width: 100%;
        }
        .grid-3 .field-row {
            display: table-cell;
            width: 33.33%;
            vertical-align: top;
        }
        .grid-4 {
            display: table;
            width: 100%;
        }
        .grid-4 .field-row {
            display: table-cell;
            width: 25%;
            vertical-align: top;
        }
        .textarea-value {
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SISTEMA DE GESTIÓN DE ACTIVOS FIJOS E INFORMÁTICOS</h1>
        <h2>FICHA DE ACTIVO</h2>
    </div>

    <!-- Identificación del Activo -->
    <div class="section">
        <h2>IDENTIFICACIÓN DEL ACTIVO</h2>
        <div class="grid-3">
            <div class="field-row">
                <div class="field-label">Marca:</div>
                <div class="field-value">{{ $data['marca'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Modelo:</div>
                <div class="field-value">{{ $data['modelo'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Etiqueta:</div>
                <div class="field-value">{{ $data['etiqueta'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Serial:</div>
                <div class="field-value">{{ $data['serial'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">S.O.:</div>
                <div class="field-value">{{ $data['so'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Número de Reporte:</div>
                <div class="field-value">{{ $data['numero_reporte'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Cap. D.D.:</div>
                <div class="field-value">{{ $data['cap_dd'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Memoria RAM:</div>
                <div class="field-value">{{ $data['memoria_ram'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Procesador:</div>
                <div class="field-value">{{ $data['procesador'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">MAC Address:</div>
                <div class="field-value">{{ $data['mac_address'] ?? '' }}</div>
            </div>
        </div>
    </div>

    <!-- Mantenimiento y Soporte -->
    <div class="section">
        <h2>MANTENIMIENTO Y SOPORTE</h2>
        <div class="grid-3">
            <div class="field-row">
                <div class="field-label">Tipo:</div>
                <div class="field-value">{{ $data['tipo'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Analista:</div>
                <div class="field-value">{{ $data['analista'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Componentes reemplazados:</div>
                <div class="field-value">{{ $data['componentes_reemplazados'] ?? '' }}</div>
            </div>
        </div>
        <div class="field-row">
            <div class="field-label">Evaluación:</div>
            <div class="field-value textarea-value">{{ $data['evaluacion'] ?? '' }}</div>
        </div>
    </div>

    <!-- Inventario y Logística -->
    <div class="section">
        <h2>INVENTARIO Y LOGÍSTICA</h2>
        <div class="grid-4">
            <div class="field-row">
                <div class="field-label">Condición física:</div>
                <div class="field-value">{{ $data['condicion_fisica'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Estado:</div>
                <div class="field-value">{{ $data['estado'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Para:</div>
                <div class="field-value">{{ $data['para'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Número(s) de Reporte:</div>
                <div class="field-value">{{ $data['numero_reporte_inv'] ?? '' }}</div>
            </div>
        </div>
    </div>

    <!-- Diagnóstico -->
    <div class="section">
        <h2>DIAGNÓSTICO</h2>
        <div class="field-row">
            <div class="field-label">Diagnóstico:</div>
            <div class="field-value textarea-value">{{ $data['diagnostico'] ?? '' }}</div>
        </div>
    </div>

    <!-- Ubicación del Usuario -->
    <div class="section">
        <h2>UBICACIÓN DEL USUARIO</h2>
        <div class="grid-3">
            <div class="field-row">
                <div class="field-label">Zona:</div>
                <div class="field-value">{{ $data['zona'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Área:</div>
                <div class="field-value">{{ $data['area'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Localidad:</div>
                <div class="field-value">{{ $data['localidad'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Dirección:</div>
                <div class="field-value">{{ $data['direccion'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Indicador:</div>
                <div class="field-value">{{ $data['indicador'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Departamento:</div>
                <div class="field-value">{{ $data['departamento'] ?? '' }}</div>
            </div>
        </div>
    </div>

    <!-- Responsable -->
    <div class="section">
        <h2>RESPONSABLE</h2>
        <div class="grid-4">
            <div class="field-row">
                <div class="field-label">Nombre:</div>
                <div class="field-value">{{ $data['responsable_nombre'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Indicador:</div>
                <div class="field-value">{{ $data['responsable_indicador'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Cédula Identidad:</div>
                <div class="field-value">{{ $data['responsable_cedula'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Departamento:</div>
                <div class="field-value">{{ $data['responsable_departamento'] ?? '' }}</div>
            </div>
        </div>
    </div>

    <!-- Equipo Solucionador -->
    <div class="section">
        <h2>EQUIPO SOLUCIONADOR</h2>
        <div class="grid-3">
            <div class="field-row">
                <div class="field-label">Indicador:</div>
                <div class="field-value">{{ $data['equipo_nombre'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Firma:</div>
                <div class="field-value">{{ $data['equipo_firma'] ?? '' }}</div>
            </div>
            <div class="field-row">
                <div class="field-label">Gerencia:</div>
                <div class="field-value">{{ $data['gerencia'] ?? '' }}</div>
            </div>
        </div>
        <div class="grid-2">
            <div class="field-row">
                <div class="field-label">Fecha:</div>
                <div class="field-value">{{ $data['fecha_traslado'] ?? '' }}</div>
            </div>
        </div>
    </div>

    <!-- Observación -->
    <div class="section">
        <h2>OBSERVACIÓN</h2>
        <div class="field-row">
            <div class="field-label">Observación:</div>
            <div class="field-value textarea-value">{{ $data['observacion'] ?? '' }}</div>
        </div>
    </div>

    <div class="footer">
        <p>Documento generado automáticamente por el Sistema SAGIF - {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>
