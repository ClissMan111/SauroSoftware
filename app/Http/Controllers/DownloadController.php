<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::activos()->orderBy('fecha_publicacion', 'desc')->get();
        return view('pages.descargas', compact('downloads'));
    }

    /**
     * Incrementa el contador de descargas y redirige al archivo.
     */
    public function download(Download $download)
    {
        if (!$download->activo) {
            abort(404);
        }

        $download->increment('descargas_count');

        if ($download->archivo_url) {
            return redirect($download->archivo_url);
        }

        return back()->with('info', 'El archivo no está disponible aún.');
    }
}
