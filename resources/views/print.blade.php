<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $search_type === 'serial' ? ($assetFile->asset->serial_number ?: $assetFile->asset->tag) : ($assetFile->asset->tag ?: $assetFile->asset->serial_number) }}</title>
  <style>
    .page{width:210mm; max-width:100%; margin:0 auto;}
/* Estilos para la ficha de activo - diseñado para impresión en carta */
@page { size: Letter; margin: 12mm; }
html,body{height:100%;}
body{font-family: 'Segoe UI', Arial, Helvetica, sans-serif; color:#222; background:white;}
.page{width:8.5in; max-width:100%; margin:0 auto;}
@page { size: Letter; margin: 10mm; }
body{font-family: 'Segoe UI', Arial, Helvetica, sans-serif; color:#222; background:white; font-size:11px}
.title{ text-align:center; margin:6px 0 8px 0;}
.title h1{font-size:18px; letter-spacing:1px; margin:0;}
.main-table{width:100%; border-collapse:collapse; border:1px solid #444; font-size:11px;}
.main-table td{border:1px solid #444; padding:4px; vertical-align:middle}
.main-table .label{background:#f0f0f0; font-weight:700; width:12%;}
.main-table .label.small{font-weight:700; font-size:11px; background:#eee}
.main-table .input{background:#fff;}
.main-table .wide{width:30%;}
.section-header .header{background:#333;color:#fff;text-align:center;font-weight:700;padding:8px}
.main-table .header{background:#333;color:#fff;text-align:center;font-weight:700;padding:6px}
.checkbox-cell{height:26px; background:#fff}
.header{background:#333;color:#fff}
.ficha{margin:0}
.footnote{font-size:10px; text-align:right; margin-top:8px}

/* Sección de título de sección (p. ej. UBICACIÓN DEL USUARIO) */
.main-table .section-title{
  background:#2f78b4; color:#fff; font-weight:800; text-align:center; font-size:12px; letter-spacing:1px;
}

/* Espaciado entre secciones para mayor claridad */
.main-table tr.section-header td{border-top:2px solid #333}

/* Mejor separación visual entre secciones */

/* Ajustes de impresión: asegurar bordes y colores de fondo en PDF */
@media print{
  body{margin:0}
  .page{box-shadow:none}
  .main-table td{border-color:#000}
  .main-table .section-title{background:#000;color:#fff}
}

/* Ajustes responsivos en pantalla */
@media (max-width:800px){
  .main-table td{font-size:11px;padding:4px}
  .title h1{font-size:16px}
}

/* Estilo para casillas (checkbox visual) */
.box{
  width:16px;
  height:16px;
  border:1.5px solid #444;
  display:inline-block;
  margin:4px auto;
}
.checkbox-cell{height:28px; text-align:center}

/* Campos uniformes: cada celda .input contendrá un bloque .field
   que asegura ancho 100% y altura consistente. Para textos largos se
   usa .field.multiline con mayor altura. */
.main-table .field{
  display:block;
  width:100%;
  height:28px;
  box-sizing:border-box;
  word-wrap: break-word;
  overflow-wrap: break-word;
  white-space: normal;
}
.main-table .field.multiline{height:80px}

/* Campo reducido: limita el ancho visual del bloque dentro de la celda */
.main-table td.input.narrow .field{max-width:60px;margin:0 auto}
/* Marca: campo más estrecho visualmente */
.main-table td.input.brand-narrow .field{max-width:40px;margin:0}
.main-table td.input.brand-narrow{padding-left:4px}
.main-table td.input.model-wide .field{max-width:240px;margin:0}

@media print{
  .box{border-color:#000}
}

/* Sub-secciones dentro de la ficha */
.subsection .subheader,
.subheader{
  background:#666;
  color:#fff;
  font-weight:700;
  padding:6px 8px;
  text-align:left;
  letter-spacing:0.5px;
}
.subsection td{border-top:1px solid #888}

@media print{
  .subheader{background:#000;color:#fff}
}

/* Ocultar celdas marcadas como trailing-empty para limpiar filas */
.trailing-empty{display:none}
  </style>
</head>
<body onload="window.print();">
  <div class="page">
    <header class="title">
      <h1>{{ $assetFile->asset->tag ?: $assetFile->asset->serial_number }}</h1>
    </header>

    <main class="ficha">
      <table class="main-table" cellspacing="0" cellpadding="6">
        <!-- Encabezado principal: identificación del activo -->
        @php $inv = null; @endphp
        <tr>
          <td class="label">Marca</td>
          <td class="input brand-narrow"><div class="field">{{ $assetFile->asset->brand ?? '' }}</div></td>
          <td class="label">Modelo</td>
          <td class="input model-wide" colspan="2"><div class="field">{{ $assetFile->asset->model ?? '' }}</div></td>
          <td class="label">Etiqueta</td>
          <td class="input" colspan="2"><div class="field">{{ $assetFile->asset->tag ?? '' }}</div></td>
        </tr>

        <tr>
          <td class="label">Serial</td>
          <td class="input" colspan="3"><div class="field">{{ $assetFile->asset->serial_number ?? '' }}</div></td>
          <td class="label">S.O.</td>
          <td class="input"><div class="field">{{ $assetFile->asset->operating_system ?? '' }}</div></td>
          <td class="label">Número de Reporte</td>
          <td class="input narrow"><div class="field">{{ $assetFile->asset->numero_reporte ?? '' }}</div></td>
        </tr>

        <tr>
          <td class="label">Cap. D.D.</td>
          <td class="input narrow"><div class="field">{{ $assetFile->asset->hard_drive_capacity ?? '' }}</div></td>
          <td class="label">Memoria RAM</td>
          <td class="input"><div class="field">{{ $assetFile->asset->ram_memory ?? '' }}</div></td>
          <td class="label">Procesador</td>
          <td class="input"><div class="field">{{ $assetFile->asset->processor ?? '' }}</div></td>
          <td class="label">MAC Address</td>
          <td class="input"><div class="field">{{ $assetFile->asset->mac_address ?? '' }}</div></td>
        </tr>

        <!-- Mantenimiento y soporte -->
        <tr class="subsection">
          <td class="subheader" colspan="8">MANTENIMIENTO Y SOPORTE</td>
        </tr>
        <tr>
          <td class="label">Tipo</td>
          <td class="input"><div class="field">{{ $assetFile->asset->tipo ?? '' }}</div></td>
          <td class="label">Analista</td>
          <td class="input"><div class="field">{{ $assetFile->asset->analista ?? '' }}</div></td>
          <td class="label">Componentes reemplazados</td>
          <td class="input" colspan="3"><div class="field">{{ $assetFile->asset->componentes_reemplazados ?? '' }}</div></td>
        </tr>
        <tr>
          <td class="label">Evaluacion</td>
          <td class="input" colspan="7" style="vertical-align:top"><div class="field multiline">{{ $assetFile->asset->evaluacion ?? '' }}</div></td>
        </tr>

        <!-- Inventario y logística -->
        <tr class="subsection">
          <td class="subheader" colspan="8">INVENTARIO Y LOGÍSTICA</td>
        </tr>
        <tr>
          <td class="label">Condición física</td>
          <td class="input"><div class="field">{{ $assetFile->asset->condicion_fisica ?? '' }}</div></td>
          <td class="label">Estado</td>
          <td class="input"><div class="field">{{ $assetFile->asset->estado ?? '' }}</div></td>
          <td class="label">Para</td>
          <td class="input"><div class="field">{{ $assetFile->asset->para ?? '' }}</div></td>
          <td class="label">Número(s) de Reporte</td>
          <td class="input" colspan="7"><div class="field">{{ $assetFile->asset->numero_reporte_inv ?? '' }}</div></td>
        </tr>

        <!-- Diagnóstico amplio -->
        <tr>
          <td class="label">Diagnóstico</td>
          <td class="input" colspan="7" style="vertical-align:top"><div class="field multiline">{{ $assetFile->asset->diagnostico ?? '' }}</div></td>
        </tr>

        <!-- Número(s) de reporte -->
        <tr>

        </tr>

        <tr class="section-header">
          <td class="header" colspan="4">UBICACIÓN DEL USUARIO</td>
          <td class="header" colspan="4">RESPONSABLE</td>
        </tr>

        <!-- Filas con campos: a la izquierda Zona/Área/Localidad/Dirección; a la derecha datos del responsable -->
        <tr>
          <td class="label">Zona</td>
          <td class="input"><div class="field">{{ $assetFile->asset->locations?->first()?->zona ?? '' }}</div></td>
          <td class="label">Área</td>
          <td class="input"><div class="field">{{ $assetFile->asset->locations?->first()?->area ?? '' }}</div></td>
          <td class="label">Nombre</td>
          <td class="input"><div class="field">{{ $assetFile->asset->responsibles?->first()?->name ?? '' }}</div></td>
          <td class="label">Cédula Identidad</td>
          <td class="input"><div class="field">{{ $assetFile->asset->responsibles?->first()?->cedula_identidad ?? '' }}</div></td>
        </tr>

        <tr>
          <td class="label">Localidad</td>
          <td class="input"><div class="field">{{ $assetFile->asset->locations?->first()?->localidad ?? '' }}</div></td>
          <td class="label">Dirección</td>
          <td class="input"><div class="field">{{ $assetFile->asset->locations?->first()?->direccion ?? '' }}</div></td>
          <td class="label">Indicador</td>
          <td class="input"><div class="field">{{ $assetFile->asset->responsibles?->first()?->indicador ?? '' }}</div></td>
          <td class="label">Departamento</td>
          <td class="input"><div class="field">{{ $assetFile->asset->responsibles?->first()?->departamento ?? '' }}</div></td>
        </tr>

        <!-- Sección de firmas -->
        <tr class="section-header">
          <td class="header" colspan="8">Equipo Solucionador</td>
        </tr>

        <tr>
          <td class="label">Nombre</td>
          <td class="input"><div class="field">{{ $assetFile->asset->equipo_solucionador_nombre ?? (auth()->user() ? auth()->user()->nombre : '') }}</div></td>
          <td class="label">Indicador</td>
          <td class="input"><div class="field">{{ $assetFile->asset->equipo_indicador ?? (auth()->user() ? auth()->user()->indicador : '') }}</div></td>
          <td class="label">Firma</td>
          <td class="input"><div class="field">{{ $assetFile->asset->equipo_firma ?? '' }}</div></td>
          <td class="label">Gerencia</td>
          <td class="input" colspan="3"><div class="field">{{ $assetFile->asset->gerencia ?? (auth()->user() ? auth()->user()->gerencia : '') }}</div></td>
        </tr>

        <tr>
          <td class="label">Fecha</td>
          <td class="input" colspan="7"><div class="field">{{ $assetFile->asset->fecha_traslado ?? '' }}</div></td>
        </tr>

        <!-- Fila final: Observación amplia -->
        <tr>
          <td class="label">OBSERVACIÓN</td>
          <td class="input" colspan="7" style="vertical-align:top"><div class="field multiline">{{ $assetFile->asset->observacion ?? '' }}</div></td>
        </tr>

      </table>
    </main>

    <footer class="footnote">
      <p>Formato optimizado: sección de ubicación con campos en la misma fila.</p>
    </footer>
  </div>
</body>
</html>
