<?php

use Illuminate\Support\Facades\Route;

// ── Controladores públicos ────────────────────────────────────────────────────
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\NewsletterController;

// ── Controladores del panel admin ─────────────────────────────────────────────
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContactController    as AdminContactController;
use App\Http\Controllers\Admin\TicketController     as AdminTicketController;
use App\Http\Controllers\Admin\DownloadController   as AdminDownloadController;

// =============================================================================
//  SITIO PÚBLICO
// =============================================================================
Route::get('/', fn () => view('index'));
Route::get('/servicios',     fn () => view('pages.servicios'));
Route::get('/productos',     fn () => view('pages.productos'));
Route::get('/quienes-somos', fn () => view('pages.quienes-somos'));
Route::get('/que-hacemos',   fn () => view('pages.que-hacemos'));

Route::get('/contacto',  [ContactController::class, 'index']);
Route::post('/contacto', [ContactController::class, 'store'])->name('contacto.store');

Route::get('/soporte',         [SupportController::class, 'index']);
Route::post('/soporte/ticket', [SupportController::class, 'store'])->name('soporte.ticket');

Route::get('/descargas',                [DownloadController::class, 'index'])->name('descargas.index');
Route::get('/descargas/{download}/get', [DownloadController::class, 'download'])->name('descargas.download');

Route::get('/area-clientes', fn () => view('pages.area-clientes'))->name('area-clientes');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// =============================================================================
//  PANEL DE ADMINISTRACIÓN  →  /admin
// =============================================================================

// Login (sin middleware)
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get( '/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Rutas protegidas
    Route::middleware('admin')->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Contactos
        Route::get('/contacts',                    [AdminContactController::class, 'index'])->name('contacts.index');
        Route::get('/contacts/{contact}',          [AdminContactController::class, 'show'])->name('contacts.show');
        Route::patch('/contacts/{contact}/estado', [AdminContactController::class, 'updateEstado'])->name('contacts.estado');
        Route::delete('/contacts/{contact}',       [AdminContactController::class, 'destroy'])->name('contacts.destroy');

        // Tickets
        Route::get('/tickets',                   [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}',          [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::patch('/tickets/{ticket}',        [AdminTicketController::class, 'update'])->name('tickets.update');
        Route::delete('/tickets/{ticket}',       [AdminTicketController::class, 'destroy'])->name('tickets.destroy');

        // Descargas (CRUD)
        Route::get('/downloads',                     [AdminDownloadController::class, 'index'])->name('downloads.index');
        Route::get('/downloads/create',              [AdminDownloadController::class, 'create'])->name('downloads.create');
        Route::post('/downloads',                    [AdminDownloadController::class, 'store'])->name('downloads.store');
        Route::get('/downloads/{download}/edit',     [AdminDownloadController::class, 'edit'])->name('downloads.edit');
        Route::put('/downloads/{download}',          [AdminDownloadController::class, 'update'])->name('downloads.update');
        Route::delete('/downloads/{download}',       [AdminDownloadController::class, 'destroy'])->name('downloads.destroy');
        Route::patch('/downloads/{download}/toggle', [AdminDownloadController::class, 'toggle'])->name('downloads.toggle');

    });
});
