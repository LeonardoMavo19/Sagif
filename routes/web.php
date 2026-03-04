<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LibraryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth:analyst', 'verified'])->name('dashboard');

Route::middleware('auth:analyst')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Cartelera routes - accessible to all authenticated users
    Route::get('/cartelera', [App\Http\Controllers\CarteleraController::class, 'index'])->name('cartelera.index');

    // Ficha routes - requires create_assets permission for viewing and creation
    Route::middleware(['permission:create_assets'])->group(function () {
        Route::get('/ficha', [App\Http\Controllers\FichaController::class, 'index'])->name('ficha.index');
        Route::get('/crear', [App\Http\Controllers\FichaController::class, 'index'])->name('crear.index');
        Route::get('/ficha/search', [App\Http\Controllers\FichaController::class, 'search'])->name('ficha.search');
        Route::get('/crear/search', [App\Http\Controllers\FichaController::class, 'search'])->name('crear.search');
        Route::post('/ficha', [App\Http\Controllers\FichaController::class, 'store'])->name('ficha.store');
        Route::post('/ficha/generate-pdf', [App\Http\Controllers\FichaController::class, 'generatePdf'])->name('ficha.generatePdf');
        Route::post('/crear/pdf', [App\Http\Controllers\FichaController::class, 'generatePdf'])->name('crear.pdf');
    });

    // Print route - requires authentication only
    Route::post('/ficha/print', [App\Http\Controllers\PrintController::class, 'printFicha'])->name('ficha.print');
    Route::post('/ficha/save-pdf-direct', [App\Http\Controllers\FichaController::class, 'savePdfDirectly'])->name('ficha.savePdfDirect');



    // Reports routes - requires view_reports permission
    Route::middleware(['permission:view_reports'])->group(function () {
        Route::get('/reportes', [App\Http\Controllers\ReportesController::class, 'index'])->name('reportes.index');
        Route::post('/reportes/responsible', [App\Http\Controllers\ReportesController::class, 'generateResponsibleReport'])->name('reportes.responsible');
        Route::post('/reportes/maintenance', [App\Http\Controllers\ReportesController::class, 'generateMaintenanceReport'])->name('reportes.maintenance');
        Route::get('/reportes/data', [App\Http\Controllers\ReportesController::class, 'getReportData'])->name('reportes.data');
        Route::get('/reportes/activities', [App\Http\Controllers\ReportesController::class, 'activities'])->name('reportes.activities');
        // Additional GET route for AJAX download
        Route::get('/reportes/download/responsible', [App\Http\Controllers\ReportesController::class, 'downloadResponsibleReport'])->name('reportes.download.responsible');
    });

    // Usuarios routes
    Route::get('/usuarios', [App\Http\Controllers\UsuariosController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/create', [App\Http\Controllers\UsuariosController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [App\Http\Controllers\UsuariosController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{id}/edit', [App\Http\Controllers\UsuariosController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{id}', [App\Http\Controllers\UsuariosController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{id}', [App\Http\Controllers\UsuariosController::class, 'destroy'])->name('usuarios.destroy');

    // Roles routes - requires manage_roles permission
    Route::middleware(['permission:manage_roles'])->group(function () {
        Route::get('/roles', [App\Http\Controllers\RolesController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [App\Http\Controllers\RolesController::class, 'create'])->name('roles.create');
        Route::post('/roles', [App\Http\Controllers\RolesController::class, 'store'])->name('roles.store');
        Route::get('/roles/{id}/edit', [App\Http\Controllers\RolesController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{id}', [App\Http\Controllers\RolesController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{id}', [App\Http\Controllers\RolesController::class, 'destroy'])->name('roles.destroy');
        Route::patch('/roles/{id}/toggle', [App\Http\Controllers\RolesController::class, 'toggleStatus'])->name('roles.toggle');
    });
});

// Library routes
Route::middleware('auth:analyst')->group(function () {
    Route::get('/library', [LibraryController::class, 'index'])->name('library.index');
    Route::get('/library/download/{filename}', [LibraryController::class, 'download'])->name('library.download');
    Route::get('/library/view/{filename}', [LibraryController::class, 'view'])->name('library.view');
});

require __DIR__.'/auth.php';
