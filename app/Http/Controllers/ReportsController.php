<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\AssetFile;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function index()
    {
        return view('reportes');
    }

    public function listReports()
    {
        $files = Storage::files('reports');
        $reports = array_map(function($file) {
            return [
                'name' => basename($file),
                'path' => $file,
                'size' => Storage::size($file),
                'last_modified' => Storage::lastModified($file),
            ];
        }, $files);

        return view('reports.list', compact('reports'));
    }

    public function generateAssetsSummary(Request $request)
    {
        $filters = $request->all();

        // Get assets with relationships
        $query = Asset::with(['locations', 'responsibles', 'analyst', 'inventories']);

        // Apply filters
        if (!empty($filters['marca'])) {
            $query->where('marca', 'like', '%' . $filters['marca'] . '%');
        }
        if (!empty($filters['estado'])) {
            $query->whereHas('inventories', function($q) use ($filters) {
                $q->where('estado', $filters['estado']);
            });
        }
        if (!empty($filters['zona'])) {
            $query->whereHas('locations', function($q) use ($filters) {
                $q->where('zona', $filters['zona']);
            });
        }
        if (!empty($filters['departamento'])) {
            $query->whereHas('locations', function($q) use ($filters) {
                $q->where('departamento', $filters['departamento']);
            });
        }

        $assets = $query->get();

        // Generate statistics
        $stats = [
            'total_assets' => $assets->count(),
            'by_brand' => $assets->groupBy('marca')->map->count(),
            'by_status' => $assets->groupBy(function($asset) {
                return $asset->inventories->first()->estado ?? 'Sin estado';
            })->map->count(),
            'by_condition' => $assets->groupBy(function($asset) {
                return $asset->inventories->first()->condicion_fisica ?? 'Sin condición';
            })->map->count(),
            'by_zone' => $assets->groupBy(function($asset) {
                return $asset->locations->first()->zona ?? 'Sin zona';
            })->map->count(),
            'by_department' => $assets->groupBy(function($asset) {
                return $asset->locations->first()->departamento ?? 'Sin departamento';
            })->map->count(),
        ];

        $data = [
            'assets' => $assets,
            'stats' => $stats,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.assets_summary', $data);

        // Save to reports folder instead of pdfs
        $filename = 'resumen_activos_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function generateAssetsByResponsible(Request $request)
    {
        $filters = $request->all();

        // Get assets grouped by responsible person
        $query = Asset::with(['locations', 'responsibles', 'analyst']);

        if (!empty($filters['departamento'])) {
            $query->whereHas('responsibles', function($q) use ($filters) {
                $q->where('departamento', $filters['departamento']);
            });
        }

        $assets = $query->get();

        // Group by responsible person
        $groupedAssets = $assets->groupBy(function($asset) {
            $responsible = $asset->responsibles->first();
            return $responsible ? ($responsible->nombre . ' (' . $responsible->indicador . ')') : 'Sin responsable asignado';
        });

        $data = [
            'groupedAssets' => $groupedAssets,
            'totalAssets' => $assets->count(),
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.assets_by_responsible', $data);

        $filename = 'activos_por_responsable_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function generateMaintenanceSchedule(Request $request)
    {
        $filters = $request->all();

        // Get assets that need maintenance (based on some criteria)
        $query = Asset::with(['locations', 'responsibles', 'analyst', 'inventories']);

        // Filter by condition or status that might indicate maintenance need
        if (!empty($filters['condicion_fisica'])) {
            $query->whereHas('inventories', function($q) use ($filters) {
                $q->where('condicion_fisica', $filters['condicion_fisica']);
            });
        } else {
            // Default: show assets that are "Usado" (used condition might need maintenance)
            $query->whereHas('inventories', function($q) {
                $q->where('condicion_fisica', 'Usado');
            });
        }

        if (!empty($filters['estado'])) {
            $query->whereHas('inventories', function($q) use ($filters) {
                $q->where('estado', $filters['estado']);
            });
        }

        $assets = $query->get();

        $data = [
            'assets' => $assets,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.maintenance_schedule', $data);

        $filename = 'programa_mantenimiento_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }


}
