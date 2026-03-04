<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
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

        if ($search) {
            $pdfs = $pdfs->filter(function ($pdf) use ($search) {
                return stripos($pdf['name'], $search) !== false;
            });
        }

        $pdfs = $pdfs->sortByDesc('last_modified');

        return view('library.index', compact('pdfs', 'search'));
    }

    public function download($filename)
    {
        $path = 'pdfs/' . $filename;
        if (Storage::exists($path)) {
            return Storage::download($path);
        }
        abort(404);
    }

    public function view($filename)
    {
        $path = 'pdfs/' . $filename;
        if (Storage::exists($path)) {
            return response()->file(storage_path('app/' . $path));
        }
        abort(404);
    }
}
