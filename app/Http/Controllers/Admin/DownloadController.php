<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::latest()->paginate(15);
        return view('admin.downloads.index', compact('downloads'));
    }

    public function create()
    {
        return view('admin.downloads.form', ['download' => new Download()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Download::create($data);
        return redirect()->route('admin.downloads.index')
            ->with('success', 'Descarga creada correctamente.');
    }

    public function edit(Download $download)
    {
        return view('admin.downloads.form', compact('download'));
    }

    public function update(Request $request, Download $download)
    {
        $data = $this->validated($request);
        $download->update($data);
        return redirect()->route('admin.downloads.index')
            ->with('success', 'Descarga actualizada correctamente.');
    }

    public function destroy(Download $download)
    {
        $download->delete();
        return redirect()->route('admin.downloads.index')
            ->with('success', 'Descarga eliminada.');
    }

    public function toggle(Download $download)
    {
        $download->update(['activo' => !$download->activo]);
        $estado = $download->activo ? 'activada' : 'desactivada';
        return back()->with('success', "Descarga {$estado} correctamente.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nombre'            => 'required|string|max:255',
            'version'           => 'required|string|max:100',
            'descripcion'       => 'required|string',
            'categoria'         => 'required|in:software,updates,docs,tools',
            'icono'             => 'required|string|max:100',
            'tamanio'           => 'nullable|string|max:30',
            'archivo_url'       => 'nullable|url|max:500',
            'fecha_publicacion' => 'nullable|date',
            'activo'            => 'nullable|boolean',
        ]);
    }
}
