<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Models\Asset;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Responsible;
use App\Models\Maintenance;
use App\Models\Observation;

class PrintController extends Controller
{
    public function printFicha(Request $request)
    {
        $data = $request->all();
        $search_type = $data['search_type'] ?? 'etiqueta'; // Default to 'etiqueta' if not provided

        // Save or update the asset before printing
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
        ];

        // Separate location data for saving in locations table
        $locationData = [
            'zona' => $data['zona'] ?? '',
            'area' => $data['area'] ?? '',
            'localidad' => $data['localidad'] ?? '',
            'direccion' => $data['direccion'] ?? '',
        ];

        // Create or update the asset
        if (!empty($assetData['etiqueta'])) {
            $assetModel = Asset::updateOrCreate(
                ['etiqueta' => $assetData['etiqueta']],
                $assetData
            );
        } else {
            $assetModel = Asset::create($assetData);
        }

        // Create related records
        $this->createRelatedRecords($assetModel, $data, $locationData);


        $asset = (object) [
            'brand' => $data['marca'] ?? '',
            'model' => $data['modelo'] ?? '',
            'tag' => $data['etiqueta'] ?? '',
            'serial_number' => $data['serial'] ?? '',
            'operating_system' => $data['so'] ?? '',
            'numero_reporte' => $data['numero_reporte'] ?? '',
            'hard_drive_capacity' => $data['cap_dd'] ?? '',
            'ram_memory' => $data['memoria_ram'] ?? '',
            'processor' => $data['procesador'] ?? '',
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
            'locations' => collect([(object)[
                'zona' => $data['zona'] ?? '',
                'area' => $data['area'] ?? '',
                'localidad' => $data['localidad'] ?? '',
                'direccion' => $data['direccion'] ?? '',
                'indicador' => $data['indicador'] ?? '',
                'departamento' => $data['departamento'] ?? '',
            ]]),
            'responsibles' => collect([(object)[
                'name' => $data['responsable_nombre'] ?? '',
                'indicador' => $data['responsable_indicador'] ?? '',
                'cedula_identidad' => $data['responsable_cedula'] ?? '',
                'departamento' => $data['responsable_departamento'] ?? '',
            ]]),
            'analyst' => (object)['name' => $data['analista'] ?? ''],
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

        return view('print', compact('assetFile', 'search_type'));
    }

    private function createRelatedRecords($asset, $data, $locationData = null)
    {
        // Create or update maintenance record
        Maintenance::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'tipo' => $data['tipo'] ?? '',
                'analista' => $data['analista'] ?? '',
                'componentes_reemplazados' => $data['componentes_reemplazados'] ?? '',
                'evaluacion' => $data['evaluacion'] ?? '',
            ]
        );

        // Create or update inventory record
        Inventory::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'condicion_fisica' => $data['condicion_fisica'] ?? '',
                'estado' => $data['estado'] ?? '',
                'para' => $data['para'] ?? '',
                'numero_reporte' => $data['numero_reporte_inv'] ?? '',
                'diagnostico' => $data['diagnostico'] ?? '',
            ]
        );

        // Create or update location record
        if ($locationData) {
            Location::updateOrCreate(
                ['asset_id' => $asset->id],
                [
                    'zona' => $locationData['zona'] ?? '',
                    'area' => $locationData['area'] ?? '',
                    'localidad' => $locationData['localidad'] ?? '',
                    'direccion' => $locationData['direccion'] ?? '',
                ]
            );
        }

        // Create or update responsible record
        Responsible::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'nombre' => $data['responsable_nombre'] ?? '',
                'indicador' => $data['responsable_indicador'] ?? '',
                'cedula_identidad' => $data['responsable_cedula'] ?? '',
                'departamento' => $data['responsable_departamento'] ?? '',
            ]
        );

        // Create or update observation record
        Observation::updateOrCreate(
            ['asset_id' => $asset->id],
            [
                'observacion' => $data['observacion'] ?? '',
            ]
        );
    }
}
