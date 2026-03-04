<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Maintenance;
use App\Models\Inventory;
use App\Models\Location;
use App\Models\Responsible;
use App\Models\Solucionador;
use App\Models\Observation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportesController extends Controller
{
    public function index()
    {
        return view('reportes');
    }



    public function generateMaintenanceReport(Request $request)
    {
        $filters = $request->all();

        $query = Inventory::with(['asset.locations', 'asset.responsibles']);

        // Apply filters directly on inventory table
        if (!empty($filters['condicion_fisica'])) {
            $query->where('condicion_fisica', $filters['condicion_fisica']);
        }
        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        $inventories = $query->get();

        $data = [
            'inventories' => $inventories,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.maintenance', $data);

        // For AJAX requests, save PDF and return content directly
        if (request()->ajax()) {
            $filename = 'reporte_mantenimiento_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            $path = 'reports/' . $filename;
            Storage::put($path, $pdf->output());

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"'
            ]);
        }

        // For AJAX requests, save PDF and return content directly
        if (request()->ajax()) {
            $filename = 'reporte_mantenimiento_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            $path = 'reports/' . $filename;
            Storage::put($path, $pdf->output());

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Encoding' => 'identity',
                'Cache-Control' => 'no-cache'
            ]);
        }

        // For regular requests, save and download
        $filename = 'reporte_mantenimiento_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function generateLocationReport(Request $request)
    {
        $filters = $request->all();

        $query = Location::with('asset');

        if (!empty($filters['zona'])) {
            $query->where('zona', $filters['zona']);
        }
        if (!empty($filters['area'])) {
            $query->where('area', $filters['area']);
        }
        if (!empty($filters['departamento'])) {
            $query->where('departamento', $filters['departamento']);
        }

        $locations = $query->get()->groupBy(['zona', 'area']);

        $data = [
            'locations' => $locations,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.location', $data);
        $filename = 'reporte_ubicacion_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function generateResponsibleReport(Request $request)
    {
        $filters = $request->all();

        $query = Responsible::with('asset');

        if (!empty($filters['departamento'])) {
            $query->where('departamento', $filters['departamento']);
        }

        $responsibles = $query->get()->groupBy('departamento');

        $data = [
            'responsibles' => $responsibles,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.responsible', $data);

        // For AJAX requests, save PDF and return content directly
        if (request()->ajax()) {
            $filename = 'reporte_responsables_' . now()->format('Y-m-d_H-i-s') . '.pdf';
            $path = 'reports/' . $filename;
            Storage::put($path, $pdf->output());

            return response($pdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Content-Encoding' => 'identity',
                'Cache-Control' => 'no-cache'
            ]);
        }

        // For regular requests, save and download
        $filename = 'reporte_responsables_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function generateStatusReport(Request $request)
    {
        $filters = $request->all();

        $query = Asset::with(['inventories', 'locations']);

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }
        if (!empty($filters['condicion_fisica'])) {
            $query->where('condicion_fisica', $filters['condicion_fisica']);
        }

        $assets = $query->get();

        // Group by status and physical condition
        $statusSummary = $assets->groupBy(['estado', 'condicion_fisica']);

        $data = [
            'assets' => $assets,
            'statusSummary' => $statusSummary,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.status', $data);
        $filename = 'reporte_estado_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        $path = 'reports/' . $filename;
        Storage::put($path, $pdf->output());

        return $pdf->download($filename);
    }

    public function getReportData(Request $request)
    {
        $type = $request->get('type');

        switch ($type) {
            case 'responsible':
                $data = $this->getResponsibleData($request);
                break;
            case 'maintenance':
                $data = $this->getMaintenanceData($request);
                break;
            default:
                return response()->json(['error' => 'Tipo de reporte no válido'], 400);
        }

        return response()->json($data);
    }

    private function getInventoryData(Request $request)
    {
        $filters = $request->all();
        $query = Asset::with(['locations', 'responsibles']);

        // Apply filters
        if (!empty($filters['marca'])) {
            $query->where('marca', 'like', '%' . $filters['marca'] . '%');
        }
        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        return [
            'total' => $query->count(),
            'data' => $query->limit(100)->get() // Limit for preview
        ];
    }

    private function getMaintenanceData(Request $request)
    {
        $filters = $request->all();
        $query = Asset::with('maintenances');

        return [
            'total' => $query->count(),
            'data' => $query->limit(100)->get()
        ];
    }

    private function getLocationData(Request $request)
    {
        $filters = $request->all();
        $query = Location::with('asset');

        if (!empty($filters['zona'])) {
            $query->where('zona', $filters['zona']);
        }

        $locations = $query->get();
        $grouped = $locations->groupBy(['zona', 'area']);

        return [
            'total' => $locations->count(),
            'grouped' => $grouped,
            'data' => $locations->take(50)
        ];
    }

    private function getResponsibleData(Request $request)
    {
        $filters = $request->all();
        $query = Responsible::with('asset');

        if (!empty($filters['departamento'])) {
            $query->where('departamento', $filters['departamento']);
        }

        $responsibles = $query->get();
        $grouped = $responsibles->groupBy('departamento');

        return [
            'total' => $responsibles->count(),
            'grouped' => $grouped,
            'data' => $responsibles->take(50)
        ];
    }

    private function getStatusData(Request $request)
    {
        $filters = $request->all();
        $query = Asset::with('inventories');

        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        $assets = $query->get();
        $statusSummary = $assets->groupBy(['estado', 'condicion_fisica']);

        return [
            'total' => $assets->count(),
            'statusSummary' => $statusSummary,
            'data' => $assets->take(50)
        ];
    }

    public function downloadResponsibleReport(Request $request)
    {
        $filters = $request->all();

        $query = Responsible::with('asset');

        if (!empty($filters['departamento'])) {
            $query->where('departamento', $filters['departamento']);
        }

        $responsibles = $query->get()->groupBy('departamento');

        $data = [
            'responsibles' => $responsibles,
            'filters' => $filters,
            'generated_at' => now(),
            'generated_by' => Auth::user() ? Auth::user()->name : 'Sistema'
        ];

        $pdf = Pdf::loadView('reports.responsible', $data);

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="reporte_responsables_' . now()->format('Y-m-d_H-i-s') . '.pdf"'
        ]);
    }

    public function activities(Request $request)
    {
        $page = $request->get('page', 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        // Get activities from asset_histories and reports tables
        $assetHistories = DB::table('asset_histories')
            ->join('analysts', 'asset_histories.user_id', '=', 'analysts.id')
            ->leftJoin('assets', 'asset_histories.asset_id', '=', 'assets.id')
            ->select(
                'asset_histories.id',
                'asset_histories.action',
                'asset_histories.changes',
                'asset_histories.created_at',
                DB::raw('CONCAT(analysts.nombre, " (", analysts.indicador, ")") as user_name'),
                'assets.etiqueta',
                'assets.serial'
            )
            ->orderBy('asset_histories.created_at', 'desc')
            ->limit($perPage)
            ->offset($offset)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'action' => $item->action,
                    'changes' => $item->changes,
                    'created_at' => $item->created_at,
                    'user_name' => $item->user_name,
                    'asset' => $item->etiqueta ? [
                        'etiqueta' => $item->etiqueta,
                        'serial' => $item->serial
                    ] : null
                ];
            });

        $reports = DB::table('reports')
            ->join('analysts', 'reports.analyst_id', '=', 'analysts.id')
            ->select(
                'reports.id',
                DB::raw("'report_generated' as action"),
                'reports.report_type as changes',
                'reports.created_at',
                DB::raw('CONCAT(analysts.nombre, " (", analysts.indicador, ")") as user_name'),
                DB::raw('NULL as etiqueta'),
                DB::raw('NULL as serial')
            )
            ->orderBy('reports.created_at', 'desc')
            ->limit($perPage)
            ->offset($offset)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->id,
                    'action' => $item->action,
                    'changes' => $item->changes,
                    'created_at' => $item->created_at,
                    'user_name' => $item->user_name,
                    'asset' => null
                ];
            });

        // Combine and sort activities
        $allActivities = collect($assetHistories)->merge($reports)->sortByDesc('created_at')->values();

        // Paginate the combined results
        $paginatedActivities = $allActivities->slice(0, $perPage)->values();

        $hasMore = $allActivities->count() > $perPage;

        return response()->json([
            'activities' => $paginatedActivities,
            'has_more' => $hasMore,
            'page' => $page
        ]);
    }
}
