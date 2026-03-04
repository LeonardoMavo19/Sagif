<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Maintenance;
use App\Models\Observation;
use App\Models\Responsible;

class FichaController extends Controller
{
    public function index(Request $request)
    {
        $asset = null;
        $type = null;
        $isEdit = false;
        $originalEtiqueta = null;

        // Check if editing an existing ficha
        if ($request->has('edit')) {
            $editParam = $request->get('edit');

            // Check if it's a filename (contains underscores, indicating date_time_identifier format)
            if (strpos($editParam, '_') !== false) {
                // Extract identifier from filename (everything after the second underscore)
                $parts = explode('_', $editParam);
                // Remove date and time parts (first two parts: Y-m-d and H-i-s)
                array_shift($parts); // Remove date
                array_shift($parts); // Remove time
                // Join remaining parts with underscores (in case identifier contains underscores)
                $editIdentifier = implode('_', $parts);

                // Construct PDF filename
                $pdfFilename = $editParam . '.pdf';
            } else {
                $editIdentifier = $editParam;
                $pdfFilename = null;
            }

            // Try to find the asset by etiqueta or serial
            $asset = Asset::where('etiqueta', $editIdentifier)
                         ->orWhere('serial', $editIdentifier)
                         ->with(['locations', 'responsibles', 'maintenances', 'inventories', 'observations', 'analyst'])
                         ->first();

            if ($asset) {
                $type = 'etiqueta'; // Default type for editing
                $isEdit = true;
                $originalEtiqueta = $asset->etiqueta;

                // Assign related fields to asset for form population
                $asset->tipo = $asset->maintenances->first()?->tipo ?? '';
                $asset->analista = $asset->maintenances->first()?->analista ?? '';
                $asset->componentes_reemplazados = $asset->maintenances->first()?->componentes_reemplazados ?? '';
                $asset->evaluacion = $asset->maintenances->first()?->evaluacion ?? '';
                $asset->condicion_fisica = $asset->inventories->first()?->condicion_fisica ?? '';
                $asset->estado = $asset->inventories->first()?->estado ?? '';
                $asset->para = $asset->inventories->first()?->para ?? '';
                $asset->numero_reporte_inv = $asset->inventories->first()?->numero_reporte ?? '';
                $asset->diagnostico = $asset->inventories->first()?->diagnostico ?? '';
                $asset->zona = $asset->locations->first()?->zona ?? '';
                $asset->area = $asset->locations->first()?->area ?? '';
                $asset->localidad = $asset->locations->first()?->localidad ?? '';
                $asset->direccion = $asset->locations->first()?->direccion ?? '';
                $asset->responsable_nombre = $asset->responsibles->first()?->nombre ?? '';
                $asset->responsable_indicador = $asset->responsibles->first()?->indicador ?? '';
                $asset->responsable_cedula = $asset->responsibles->first()?->cedula_identidad ?? '';
                $asset->responsable_departamento = $asset->responsibles->first()?->departamento ?? '';
                $asset->observacion = $asset->observations->first()?->observacion ?? '';
            } else {
                // Asset not found in database, try to extract data from PDF file
                if ($pdfFilename && Storage::exists('pdfs/' . $pdfFilename)) {
                    $asset = $this->extractDataFromPdf('pdfs/' . $pdfFilename);
                    if ($asset) {
                        $type = 'etiqueta'; // Default type for editing
                        $isEdit = true;
                        $originalEtiqueta = $asset->etiqueta ?? '';
                    }
                }
            }
        }

        return view('crear', compact('asset', 'type', 'isEdit', 'originalEtiqueta'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
            'marca' => 'nullable|string|max:255',
            'modelo' => 'nullable|string|max:255',
            'etiqueta' => 'required|string|max:255',
            'serial' => 'nullable|string|max:255',
            'so' => 'nullable|string|max:255',
            'numero_reporte' => 'nullable|string|max:255',
            'cap_dd' => 'nullable|string|max:255',
            'memoria_ram' => 'nullable|string|max:255',
            'procesador' => 'nullable|string|max:255',
            'mac_address' => 'nullable|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'analista' => 'nullable|string|max:255',
            'componentes_reemplazados' => 'nullable|string|max:255',
            'evaluacion' => 'nullable|string',
            'condicion_fisica' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:255',
            'para' => 'nullable|string|max:255',
            'numero_reporte_inv' => 'nullable|string|max:255',
            'diagnostico' => 'nullable|string',
            'zona' => 'nullable|string|max:255',
            'area' => 'nullable|string|max:255',
            'localidad' => 'nullable|string|max:255',
            'direccion' => 'nullable|string|max:255',
            'responsable_nombre' => 'nullable|string|max:255',
            'responsable_indicador' => 'nullable|string|max:255',
            'responsable_cedula' => 'nullable|string|max:255',
            'responsable_departamento' => 'nullable|string|max:255',
            'equipo_nombre' => 'nullable|string|max:255',
            'equipo_firma' => 'nullable|string|max:255',
            'gerencia' => 'nullable|string|max:255',
            'fecha_traslado' => 'nullable|date',
            'observacion' => 'nullable|string',
        ]);

        // Check if this is an edit operation
        $isEdit = $request->has('is_edit') && $request->get('is_edit') == '1';
        $originalEtiqueta = $request->get('original_etiqueta');

        // Separate asset data (only fields in assets table)
        $assetData = [
            'marca' => $validatedData['marca'],
            'modelo' => $validatedData['modelo'],
            'etiqueta' => $validatedData['etiqueta'],
            'serial' => $validatedData['serial'],
            'so' => $validatedData['so'],
            'numero_reporte' => $validatedData['numero_reporte'],
            'cap_dd' => $validatedData['cap_dd'],
            'memoria_ram' => $validatedData['memoria_ram'],
            'procesador' => $validatedData['procesador'],
            'mac_address' => $validatedData['mac_address'],
        ];

        // Separate location data for saving in locations table
        $locationData = [
            'zona' => $validatedData['zona'],
            'area' => $validatedData['area'],
            'localidad' => $validatedData['localidad'],
            'direccion' => $validatedData['direccion'],
        ];

        // Separate maintenance data
        $maintenanceData = [
            'tipo' => $validatedData['tipo'],
            'analista' => $validatedData['analista'],
            'componentes_reemplazados' => $validatedData['componentes_reemplazados'],
            'evaluacion' => $validatedData['evaluacion'],
        ];

        // Separate inventory data
        $inventoryData = [
            'condicion_fisica' => $validatedData['condicion_fisica'],
            'estado' => $validatedData['estado'],
            'para' => $validatedData['para'],
            'numero_reporte' => $validatedData['numero_reporte_inv'],
            'diagnostico' => $validatedData['diagnostico'],
        ];

        // Separate responsible data
        $responsibleData = [
            'nombre' => $validatedData['responsable_nombre'],
            'indicador' => $validatedData['responsable_indicador'],
            'cedula_identidad' => $validatedData['responsable_cedula'],
            'departamento' => $validatedData['responsable_departamento'],
        ];

        // Separate observation data
        $observationData = [
            'observacion' => $validatedData['observacion'],
        ];

        if ($isEdit && $originalEtiqueta) {
            // Find the existing asset by original etiqueta or serial
            $asset = Asset::where('etiqueta', $originalEtiqueta)
                         ->orWhere('serial', $originalEtiqueta)
                         ->first();

            if ($asset) {
                // Update the existing asset (only fields in assets table)
                $asset->update($assetData);

                // Update related records
                $this->updateRelatedRecords($asset, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);

            } else {
                // Fallback: create new asset if original not found
                $asset = Asset::create($assetData);

            // Create related records
            $this->createRelatedRecords($asset, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);

            }
        } else {
            // Create new asset (original behavior)
            $asset = Asset::updateOrCreate(
                ['etiqueta' => $assetData['etiqueta']],
                $assetData
            );

            // Create related records
            $this->createRelatedRecords($asset, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);


        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'asset_id' => $asset->id]);
        exit;
        } catch (\Exception $e) {
            Log::error('Error in FichaController@store: ' . $e->getMessage());
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            exit;
        }
    }

    public function generatePdf(Request $request)
    {
        $data = $request->all();

        // Check if this is an edit operation or new creation
        $isEdit = isset($data['asset_id']) && $data['asset_id'];

        // Separate asset data (only fields in assets table) from related data
        $assetData = [
            'marca' => $data['marca'] ?? '',
            'modelo' => $data['modelo'] ?? '',
            'etiqueta' => $data['etiqueta'] ?? '',
            'serial' => $data['serial'] ?? '',
            'so' => $data['so'] ?? '',
            'numero_reporte' => $data['numero_reporte'] ?? '',
            'cap_dd' => $data['cap_dd'] ?? '',
            'memoria_ram' => $data['memoria_ram'] ?? '',
            'mac_address' => $data['mac_address'] ?? '',
        ];

        // Separate location data for saving in locations table
        $locationData = [
            'zona' => $data['zona'] ?? '',
            'area' => $data['area'] ?? '',
            'localidad' => $data['localidad'] ?? '',
            'direccion' => $data['direccion'] ?? '',
            'indicador' => $data['indicador'] ?? '',
            'departamento' => $data['departamento'] ?? '',
        ];

        // Separate maintenance data
        $maintenanceData = [
            'tipo' => $data['tipo'] ?? '',
            'analista' => $data['analista'] ?? '',
            'componentes_reemplazados' => $data['componentes_reemplazados'] ?? '',
            'evaluacion' => $data['evaluacion'] ?? '',
        ];

        // Separate inventory data
        $inventoryData = [
            'condicion_fisica' => $data['condicion_fisica'] ?? '',
            'estado' => $data['estado'] ?? '',
            'para' => $data['para'] ?? '',
            'numero_reporte' => $data['numero_reporte_inv'] ?? '',
            'diagnostico' => $data['diagnostico'] ?? '',
        ];

        // Separate responsible data
        $responsibleData = [
            'nombre' => $data['responsable_nombre'] ?? '',
            'indicador' => $data['responsable_indicador'] ?? '',
            'cedula_identidad' => $data['responsable_cedula'] ?? '',
            'departamento' => $data['responsable_departamento'] ?? '',
        ];

        // Separate observation data
        $observationData = [
            'observacion' => $data['observacion'] ?? '',
        ];

        if ($isEdit) {
            // Update existing asset
            $assetModel = Asset::find($data['asset_id']);
            if ($assetModel) {
                $assetModel->update($assetData);
                // Update related records
                $this->updateRelatedRecords($assetModel, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);
            } else {
                // Asset not found, create new one
                $assetModel = Asset::updateOrCreate(
                    ['etiqueta' => $assetData['etiqueta']],
                    $assetData
                );
                // Create related records
                $this->createRelatedRecords($assetModel, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);
            }
        } else {
            // Create new asset
            $assetModel = Asset::updateOrCreate(
                ['etiqueta' => $assetData['etiqueta']],
                $assetData
            );
            // Create related records
            $this->createRelatedRecords($assetModel, $maintenanceData, $inventoryData, $locationData, $responsibleData, $observationData);
        }

        // Load related data
        $assetModel->load(['locations', 'responsibles', 'maintenances', 'inventories']);

        // Create assetFile object for PDF generation
        $asset = (object) [
            'brand' => $assetModel->marca,
            'model' => $assetModel->modelo,
            'tag' => $assetModel->etiqueta,
            'serial_number' => $assetModel->serial,
            'operating_system' => $assetModel->so,
            'numero_reporte' => $assetModel->numero_reporte,
            'hard_drive_capacity' => $assetModel->cap_dd,
            'ram_memory' => $assetModel->memoria_ram,
            'processor' => $assetModel->procesador,
            'mac_address' => $assetModel->mac_address,
            'tipo' => $assetModel->maintenances->first()->tipo ?? '',
            'analista' => $assetModel->maintenances->first()->analista ?? '',
            'componentes_reemplazados' => $assetModel->maintenances->first()->componentes_reemplazados ?? '',
            'evaluacion' => $assetModel->maintenances->first()->evaluacion ?? '',
            'condicion_fisica' => $assetModel->inventories->first()->condicion_fisica ?? '',
            'estado' => $assetModel->inventories->first()->estado ?? '',
            'para' => $assetModel->inventories->first()->para ?? '',
            'numero_reporte_inv' => $assetModel->inventories->first()->numero_reporte ?? '',
            'diagnostico' => $data['diagnostico'] ?? '',
            'locations' => $assetModel->locations->map(function($location) {
                return (object)[
                    'zona' => $location->zona,
                    'area' => $location->area,
                    'localidad' => $location->localidad,
                    'direccion' => $location->direccion,
                    'indicador' => $location->indicador,
                    'departamento' => $location->departamento,
                ];
            }),
            'responsibles' => $assetModel->responsibles->map(function($responsible) {
                return (object)[
                    'name' => $responsible->nombre,
                    'indicador' => $responsible->indicador,
                    'cedula_identidad' => $responsible->cedula_identidad,
                    'departamento' => $responsible->departamento,
                ];
            }),
            'analyst' => (object)['name' => $assetModel->maintenances->first()->analista ?? ''],
            'equipo_solucionador_nombre' => $data['equipo_solucionador_nombre'] ?? '',
            'equipo_indicador' => $data['equipo_nombre'] ?? '',
            'equipo_nombre' => $data['equipo_nombre'] ?? '',
            'equipo_firma' => $data['equipo_firma'] ?? '',
            'gerencia' => $data['gerencia'] ?? '',
            'fecha_traslado' => $data['fecha_traslado'] ?? '',
            'observacion' => $data['observacion'] ?? '',
        ];
        $assetFile = (object) [
            'asset' => $asset,
            'creator' => auth()->user(),
            'created_at' => now(),
            'file_size' => 0,
        ];

        // Generate PDF
        $pdf = Pdf::loadView('pdf.ficha', compact('assetFile'));

        // Generate filename with date + etiqueta/serial format
        $identifier = $assetModel->etiqueta ?: $assetModel->serial ?: 'SIN_IDENTIFICADOR';
        $filename = now()->format('Y-m-d_H-i-s') . '_' . $identifier . '.pdf';

        // Store the PDF
        $path = 'fichas/' . $filename;
        Storage::put($path, $pdf->output());

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }



    public function search(Request $request)
    {
        $query = $request->get('query');
        $type = $request->get('type');

        $asset = null;
        if ($type === 'etiqueta') {
            $asset = Asset::with(['locations', 'responsibles', 'maintenances', 'inventories', 'observations', 'analyst'])->where('etiqueta', $query)->first();
        } elseif ($type === 'serial') {
            $asset = Asset::with(['locations', 'responsibles', 'maintenances', 'inventories', 'observations', 'analyst'])->where('serial', $query)->first();
        }

        if ($asset) {
            // Assign related fields to asset for form population
            $asset->tipo = $asset->maintenances->first()?->tipo ?? '';
            $asset->analista = $asset->maintenances->first()?->analista ?? '';
            $asset->componentes_reemplazados = $asset->maintenances->first()?->componentes_reemplazados ?? '';
            $asset->evaluacion = $asset->maintenances->first()?->evaluacion ?? '';
            $asset->condicion_fisica = $asset->inventories->first()?->condicion_fisica ?? '';
            $asset->estado = $asset->inventories->first()?->estado ?? '';
            $asset->para = $asset->inventories->first()?->para ?? '';
            $asset->numero_reporte_inv = $asset->inventories->first()?->numero_reporte ?? '';
            $asset->diagnostico = $asset->inventories->first()?->diagnostico ?? '';
            $asset->zona = $asset->locations->first()?->zona ?? '';
            $asset->area = $asset->locations->first()?->area ?? '';
            $asset->localidad = $asset->locations->first()?->localidad ?? '';
            $asset->direccion = $asset->locations->first()?->direccion ?? '';
            $asset->responsable_nombre = $asset->responsibles->first()?->nombre ?? '';
            $asset->responsable_indicador = $asset->responsibles->first()?->indicador ?? '';
            $asset->responsable_cedula = $asset->responsibles->first()?->cedula_identidad ?? '';
            $asset->responsable_departamento = $asset->responsibles->first()?->departamento ?? '';
            $asset->observacion = $asset->observations->first()?->observacion ?? '';
        }

        return view('crear', compact('asset', 'type'));
    }

    public function printFicha(Request $request)
    {
        $data = $request->all();

        // Find the asset by etiqueta or serial
        $assetModel = Asset::where('etiqueta', $data['etiqueta'] ?? '')
                           ->orWhere('serial', $data['serial'] ?? '')
                           ->first();

        if (!$assetModel) {
            return response()->json(['error' => 'Asset not found'], 404);
        }

        // Load related data
        $assetModel->load(['locations', 'responsibles', 'maintenances', 'inventories', 'observations']);

        // Prepare data for view
        $asset = (object) [
            'brand' => $assetModel->marca,
            'model' => $assetModel->modelo,
            'tag' => $assetModel->etiqueta,
            'serial_number' => $assetModel->serial,
            'operating_system' => $assetModel->so,
            'numero_reporte' => $assetModel->numero_reporte,
            'hard_drive_capacity' => $assetModel->cap_dd,
            'ram_memory' => $assetModel->memoria_ram,
            'processor' => $assetModel->procesador,
            'mac_address' => $assetModel->mac_address,
            'tipo' => $assetModel->maintenances->first()->tipo ?? '',
            'analista' => $assetModel->maintenances->first()->analista ?? '',
            'componentes_reemplazados' => $assetModel->maintenances->first()->componentes_reemplazados ?? '',
            'evaluacion' => $assetModel->maintenances->first()->evaluacion ?? '',
            'condicion_fisica' => $assetModel->inventories->first()->condicion_fisica ?? '',
            'estado' => $assetModel->inventories->first()->estado ?? '',
            'para' => $assetModel->inventories->first()->para ?? '',
            'numero_reporte_inv' => $assetModel->inventories->first()->numero_reporte ?? '',
            'diagnostico' => $assetModel->inventories->first()->diagnostico ?? '',
            'locations' => $assetModel->locations->map(function($location) {
                return (object)[
                    'zona' => $location->zona,
                    'area' => $location->area,
                    'localidad' => $location->localidad,
                    'direccion' => $location->direccion,
                ];
            }),
            'responsibles' => $assetModel->responsibles->map(function($responsible) {
                return (object)[
                    'name' => $responsible->nombre,
                    'indicador' => $responsible->indicador,
                    'cedula_identidad' => $responsible->cedula_identidad,
                    'departamento' => $responsible->departamento,
                ];
            }),
            'analyst' => (object)['name' => $assetModel->maintenances->first()->analista ?? ''],
            'equipo_solucionador_nombre' => $data['equipo_solucionador_nombre'] ?? '',
            'equipo_nombre' => $data['equipo_nombre'] ?? '',
            'equipo_firma' => $data['equipo_firma'] ?? '',
            'gerencia' => $data['gerencia'] ?? '',
            'fecha_traslado' => $data['fecha_traslado'] ?? '',
            'observacion' => $data['observacion'] ?? '',
        ];
        $assetFile = (object) [
            'asset' => $asset,
            'creator' => auth()->user(),
            'created_at' => now(),
            'file_size' => 0,
        ];
        return view('ficha', compact('assetFile'));
    }

    public function savePdfDirectly(Request $request)
    {
        $data = $request->all();

        // Save the asset to the database first
        $assetData = [
            'marca' => $data['marca'] ?? '',
            'modelo' => $data['modelo'] ?? '',
            'etiqueta' => $data['etiqueta'] ?? '',
            'serial' => $data['serial'] ?? '',
            'so' => $data['so'] ?? '',
            'numero_reporte' => $data['numero_reporte'] ?? '',
            'cap_dd' => $data['cap_dd'] ?? '',
            'memoria_ram' => $data['memoria_ram'] ?? '',
            'procesador' => $data['procesador'] ?? '',
            'mac_address' => $data['mac_address'] ?? '',
            'tipo' => $data['tipo'] ?? '',
            'analista' => $data['analista'] ?? '',
            'componentes_reemplazados' => $data['componentes_reemplazados'] ?? '',
            'evaluacion' => $data['evaluacion'] ?? '',
            'condicion_fisica' => $data['condicion_fisica'] ?? '',
            'estado' => $data['estado'] ?? '',
            'para' => $data['para'] ?? '',
            'numero_reporte_inv' => $data['numero_reporte_inv'] ?? '',
            'diagnostico' => $data['diagnostico'] ?? '',
            'zona' => $data['zona'] ?? '',
            'area' => $data['area'] ?? '',
            'localidad' => $data['localidad'] ?? '',
            'direccion' => $data['direccion'] ?? '',
            'indicador' => $data['indicador'] ?? '',
            'departamento' => $data['departamento'] ?? '',
            'responsable_nombre' => $data['responsable_nombre'] ?? '',
            'responsable_indicador' => $data['responsable_indicador'] ?? '',
            'responsable_cedula' => $data['responsable_cedula'] ?? '',
            'responsable_departamento' => $data['responsable_departamento'] ?? '',
            'equipo_nombre' => $data['equipo_nombre'] ?? '',
            'equipo_firma' => $data['equipo_firma'] ?? '',
            'gerencia' => $data['gerencia'] ?? '',
            'fecha_traslado' => $data['fecha_traslado'] ?? '',
            'observacion' => $data['observacion'] ?? '',
        ];

        // Create or update the asset
        $assetModel = Asset::updateOrCreate(
            ['etiqueta' => $assetData['etiqueta']],
            $assetData
        );

        // Load related data
        $assetModel->load(['locations', 'responsibles', 'maintenances', 'inventories']);

        $asset = (object) [
            'brand' => $assetModel->marca,
            'model' => $assetModel->modelo,
            'tag' => $assetModel->etiqueta,
            'serial_number' => $assetModel->serial,
            'operating_system' => $assetModel->so,
            'numero_reporte' => $assetModel->numero_reporte,
            'hard_drive_capacity' => $assetModel->cap_dd,
            'ram_memory' => $assetModel->memoria_ram,
            'processor' => $assetModel->procesador,
            'mac_address' => $assetModel->mac_address,
            'tipo' => $assetModel->maintenances->first()->tipo ?? '',
            'analista' => $assetModel->maintenances->first()->analista ?? '',
            'componentes_reemplazados' => $assetModel->maintenances->first()->componentes_reemplazados ?? '',
            'evaluacion' => $assetModel->maintenances->first()->evaluacion ?? '',
            'condicion_fisica' => $assetModel->inventories->first()->condicion_fisica ?? '',
            'estado' => $assetModel->inventories->first()->estado ?? '',
            'para' => $assetModel->inventories->first()->para ?? '',
            'numero_reporte_inv' => $assetModel->inventories->first()->numero_reporte ?? '',
            'diagnostico' => $assetModel->inventories->first()->diagnostico ?? '',
            'locations' => $assetModel->locations->map(function($location) {
                return (object)[
                    'zona' => $location->zona,
                    'area' => $location->area,
                    'localidad' => $location->localidad,
                    'direccion' => $location->direccion,
                    'indicador' => $location->indicador,
                    'departamento' => $location->departamento,
                ];
            }),
            'responsibles' => $assetModel->responsibles->map(function($responsible) {
                return (object)[
                    'name' => $responsible->nombre,
                    'indicador' => $responsible->indicador,
                    'cedula_identidad' => $responsible->cedula_identidad,
                    'departamento' => $responsible->departamento,
                ];
            }),
            'analyst' => (object)['name' => $assetModel->maintenances->first()->analista ?? ''],
            'equipo_solucionador_nombre' => $data['equipo_solucionador_nombre'] ?? '',
            'equipo_nombre' => $data['equipo_nombre'] ?? '',
            'equipo_firma' => $data['equipo_firma'] ?? '',
            'gerencia' => $data['gerencia'] ?? '',
            'fecha_traslado' => $data['fecha_traslado'] ?? '',
            'observacion' => $data['observacion'] ?? '',
        ];
        $assetFile = (object) [
            'asset' => $asset,
            'creator' => auth()->user(),
            'created_at' => now(),
            'file_size' => 0,
        ];

        // Set filename based on search_type
        $search_type = $data['search_type'] ?? 'etiqueta';

        // Render the print view to HTML
        $html = view('print', compact('assetFile', 'search_type'))->render();

        // Generate PDF from HTML
        $pdf = Pdf::loadHTML($html);
        $identifier = $data[$search_type] ?: 'SIN_IDENTIFICADOR';
        $filename = now()->format('Y-m-d_H-i-s') . '_' . $identifier . '.pdf';

        // Store the PDF
        $path = 'fichas/' . $filename;
        Storage::put($path, $pdf->output());

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    private function extractDataFromPdf($filePath)
    {
        try {
            $parser = new Parser();
            $pdf = $parser->parseFile(storage_path('app/' . $filePath));
            $text = $pdf->getText();

            // Create a mock asset object with extracted data
            $asset = new \stdClass();

            // Extract data using regex patterns based on the PDF structure
            // These patterns need to be adjusted based on the actual PDF content structure

            // Example patterns (adjust based on actual PDF format):
            if (preg_match('/Etiqueta:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->etiqueta = trim($matches[1]);
            }

            if (preg_match('/Serial:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->serial = trim($matches[1]);
            }

            if (preg_match('/Marca:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->marca = trim($matches[1]);
            }

            if (preg_match('/Modelo:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->modelo = trim($matches[1]);
            }

            if (preg_match('/Sistema Operativo:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->so = trim($matches[1]);
            }

            if (preg_match('/Capacidad DD:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->cap_dd = trim($matches[1]);
            }

            if (preg_match('/Memoria RAM:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->memoria_ram = trim($matches[1]);
            }

            if (preg_match('/Procesador:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->procesador = trim($matches[1]);
            }

            if (preg_match('/MAC Address:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->mac_address = trim($matches[1]);
            }

            if (preg_match('/Tipo:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->tipo = trim($matches[1]);
            }

            if (preg_match('/Analista:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->analista = trim($matches[1]);
            }

            if (preg_match('/Condición Física:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->condicion_fisica = trim($matches[1]);
            }

            if (preg_match('/Estado:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->estado = trim($matches[1]);
            }

            if (preg_match('/Zona:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->zona = trim($matches[1]);
            }

            if (preg_match('/Área:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->area = trim($matches[1]);
            }

            if (preg_match('/Localidad:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->localidad = trim($matches[1]);
            }

            if (preg_match('/Dirección:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->direccion = trim($matches[1]);
            }

            if (preg_match('/Indicador:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->indicador = trim($matches[1]);
            }

            if (preg_match('/Departamento:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->departamento = trim($matches[1]);
            }

            if (preg_match('/Responsable Nombre:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->responsable_nombre = trim($matches[1]);
            }

            if (preg_match('/Responsable Indicador:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->responsable_indicador = trim($matches[1]);
            }

            if (preg_match('/Responsable Cédula:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->responsable_cedula = trim($matches[1]);
            }

            if (preg_match('/Responsable Departamento:\s*([^\n\r]+)/i', $text, $matches)) {
                $asset->responsable_departamento = trim($matches[1]);
            }

            // Create location collection with extracted data
            $asset->locations = collect([
                (object)[
                    'zona' => $asset->zona ?? '',
                    'area' => $asset->area ?? '',
                    'localidad' => $asset->localidad ?? '',
                    'direccion' => $asset->direccion ?? '',
                    'indicador' => $asset->indicador ?? '',
                    'departamento' => $asset->departamento ?? '',
                ]
            ]);

            // Create responsibles collection with extracted data
            $asset->responsibles = collect([
                (object)[
                    'nombre' => $asset->responsable_nombre ?? '',
                    'indicador' => $asset->responsable_indicador ?? '',
                    'cedula_identidad' => $asset->responsable_cedula ?? '',
                    'departamento' => $asset->responsable_departamento ?? '',
                ]
            ]);

            // Create analyst object with extracted data
            $asset->analyst = (object)['nombre' => $asset->analista ?? ''];

            return $asset;

        } catch (\Exception $e) {
            Log::error('Error extracting data from PDF: ' . $e->getMessage());
            return null;
        }
    }

    private function createRelatedRecords(Asset $asset, array $maintenanceData, array $inventoryData, array $locationData, array $responsibleData, array $observationData)
    {
        // Create or update maintenance record
        Maintenance::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'tipo' => $maintenanceData['tipo'] ?? null,
                'analista' => $maintenanceData['analista'] ?? null,
                'componentes_reemplazados' => $maintenanceData['componentes_reemplazados'] ?? null,
                'evaluacion' => $maintenanceData['evaluacion'] ?? null,
            ]
        );

        // Create or update inventory record
        Inventory::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'condicion_fisica' => $inventoryData['condicion_fisica'] ?? null,
                'estado' => $inventoryData['estado'] ?? null,
                'para' => $inventoryData['para'] ?? null,
                'numero_reporte' => $inventoryData['numero_reporte'] ?? null,
                'diagnostico' => $inventoryData['diagnostico'] ?? null,
            ]
        );

        // Create or update location record
        Location::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'zona' => $locationData['zona'] ?? null,
                'area' => $locationData['area'] ?? null,
                'localidad' => $locationData['localidad'] ?? null,
                'direccion' => $locationData['direccion'] ?? null,
            ]
        );

        // Create or update responsible record
        Responsible::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'nombre' => $responsibleData['nombre'] ?? null,
                'indicador' => $responsibleData['indicador'] ?? null,
                'cedula_identidad' => $responsibleData['cedula_identidad'] ?? null,
                'departamento' => $responsibleData['departamento'] ?? null,
            ]
        );

        // Create or update observation record
        Observation::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'observacion' => $observationData['observacion'] ?? null,
            ]
        );
    }

    private function updateRelatedRecords(Asset $asset, array $maintenanceData, array $inventoryData, array $locationData, array $responsibleData, array $observationData)
    {
        // Update or create maintenance record
        Maintenance::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'tipo' => $maintenanceData['tipo'] ?? null,
                'analista' => $maintenanceData['analista'] ?? null,
                'componentes_reemplazados' => $maintenanceData['componentes_reemplazados'] ?? null,
                'evaluacion' => $maintenanceData['evaluacion'] ?? null,
            ]
        );

        // Update or create inventory record
        Inventory::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'condicion_fisica' => $inventoryData['condicion_fisica'] ?? null,
                'estado' => $inventoryData['estado'] ?? null,
                'para' => $inventoryData['para'] ?? null,
                'numero_reporte' => $inventoryData['numero_reporte'] ?? null,
                'diagnostico' => $inventoryData['diagnostico'] ?? null,
            ]
        );

        // Update or create location record
        Location::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'zona' => $locationData['zona'] ?? null,
                'area' => $locationData['area'] ?? null,
                'localidad' => $locationData['localidad'] ?? null,
                'direccion' => $locationData['direccion'] ?? null,
            ]
        );

        // Update or create responsible record
        Responsible::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'nombre' => $responsibleData['nombre'] ?? null,
                'indicador' => $responsibleData['indicador'] ?? null,
                'cedula_identidad' => $responsibleData['cedula_identidad'] ?? null,
                'departamento' => $responsibleData['departamento'] ?? null,
            ]
        );

        // Update or create observation record
        Observation::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'observacion' => $observationData['observacion'] ?? null,
            ]
        );
    }
}
