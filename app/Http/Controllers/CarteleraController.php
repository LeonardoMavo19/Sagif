<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;
use App\Models\Analyst;
use App\Models\Report;
use App\Models\AssetHistory;
use App\Models\AssetFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Smalot\PdfParser\Parser;

class CarteleraController extends Controller
{
    public function index()
    {
        // Contar total de activos
        $totalActivos = Asset::count();

        // Contar usuarios (analistas)
        $totalUsuarios = Analyst::count();

        // Contar total de fichas PDF
        $totalFichasPdf = count(Storage::files('pdfs'));

        // Obtener fichas recientes desde la carpeta pdfs
        $recentFichas = $this->getLatestFichasFromPdfs();

        return view('cartelera', compact('totalActivos', 'totalUsuarios', 'totalFichasPdf', 'recentFichas'));
    }

    private function getActivityType($action)
    {
        switch ($action) {
            case 'created':
                return 'plus-circle';
            case 'updated':
                return 'pencil';
            case 'maintenance':
                return 'exclamation-triangle';
            case 'assigned':
                return 'person-plus';
            case 'pdf_generated':
                return 'file-earmark-pdf';
            default:
                return 'file-earmark-text';
        }
    }

    private function getActivityDescription($history, $action)
    {
        $asset = $history->asset;
        $analyst = $history->analyst;

        switch ($action) {
            case 'created':
                return "Nuevo activo registrado: {$asset->marca} {$asset->modelo}";
            case 'updated':
                return "Ficha actualizada: {$asset->marca} {$asset->modelo}";
            case 'maintenance':
                return "Mantenimiento programado: {$asset->marca} {$asset->modelo}";
            case 'assigned':
                return "Nuevo usuario registrado: " . (isset($analyst->nombre) ? $analyst->nombre : $analyst->indicador);
            case 'pdf_generated':
                return "PDF generado: {$asset->marca} {$asset->modelo}";
            default:
                return "Actividad en: {$asset->marca} {$asset->modelo}";
        }
    }

    private function getLatestFichasFromPdfs()
    {
        $files = Storage::files('pdfs');

        $pdfs = collect($files)->map(function ($file) {
            $filename = basename($file);
            $name = pathinfo($filename, PATHINFO_FILENAME);
            // Extract identifier from filename (everything after date and time parts)
            $parts = explode('_', $name);
            // Remove date and time parts (first two parts: Y-m-d and H-i-s)
            array_shift($parts); // Remove date
            array_shift($parts); // Remove time
            // Join remaining parts with underscores (in case identifier contains underscores)
            $identifier = implode('_', $parts);
            return [
                'filename' => $filename,
                'name' => $name,
                'identifier' => $identifier,
                'path' => $file,
                'size' => Storage::size($file),
                'last_modified' => Storage::lastModified($file),
            ];
        });

        $pdfs = $pdfs->sortByDesc('last_modified')->take(2);

        return $pdfs->map(function ($pdf) {
            return [
                'file_name' => $pdf['filename'],
                'formatted_filename' => $pdf['name'],
                'created_at' => \Carbon\Carbon::createFromTimestamp($pdf['last_modified'])->diffForHumans(),
            ];
        })->toArray();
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
}
