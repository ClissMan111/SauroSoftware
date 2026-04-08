@extends('admin.layouts.admin')

@php
    $isEdit  = $download->exists;
    $title   = $isEdit ? 'Editar: '.$download->nombre : 'Nueva Descarga';
    $action  = $isEdit
        ? route('admin.downloads.update', $download)
        : route('admin.downloads.store');
    $method  = $isEdit ? 'PUT' : 'POST';
@endphp

@section('title', $title)
@section('breadcrumb',
    '<a href="'.route('admin.dashboard').'">Dashboard</a> / '.
    '<a href="'.route('admin.downloads.index').'">Descargas</a> / '.
    '<span>'.($isEdit ? 'Editar' : 'Nueva').'</span>'
)

@section('content')

<div class="page-title">
    <div>
        <h2>{{ $title }}</h2>
        <p>{{ $isEdit ? 'Modifica los datos de esta descarga.' : 'Completa el formulario para agregar una nueva descarga.' }}</p>
    </div>
    <a href="{{ route('admin.downloads.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

@if($errors->any())
<div class="alert alert-error" style="margin-bottom:1rem;">
    <i class="fas fa-exclamation-circle"></i>
    Por favor corrige los errores:
    <ul style="margin-top:.4rem;padding-left:1.2rem;">
        @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ $action }}">
    @csrf
    @method($method)

    <div style="display:grid;grid-template-columns:1fr 320px;gap:1rem;align-items:start;">

        <!-- Datos principales -->
        <div class="form-card">
            <div class="panel-card-header">
                <h3><i class="fas fa-file-alt"></i> Información del Archivo</h3>
            </div>
            <div class="form-card-body">

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="nombre">Nombre *</label>
                        <input type="text" id="nombre" name="nombre"
                               value="{{ old('nombre', $download->nombre) }}"
                               placeholder="Ej: SauroPOS v3.5" required>
                    </div>
                    <div class="form-group">
                        <label for="version">Versión *</label>
                        <input type="text" id="version" name="version"
                               value="{{ old('version', $download->version) }}"
                               placeholder="Ej: Versión 3.5.2 - Estable" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción *</label>
                    <textarea id="descripcion" name="descripcion" required
                              placeholder="Describe el contenido y características del archivo...">{{ old('descripcion', $download->descripcion) }}</textarea>
                </div>

                <div class="form-row-2">
                    <div class="form-group">
                        <label for="categoria">Categoría *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="">Selecciona...</option>
                            @foreach(['software'=>'Software','updates'=>'Actualización','docs'=>'Documentación','tools'=>'Herramienta'] as $v => $l)
                            <option value="{{ $v }}" {{ old('categoria', $download->categoria) === $v ? 'selected':'' }}>
                                {{ $l }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tamanio">Tamaño del archivo</label>
                        <input type="text" id="tamanio" name="tamanio"
                               value="{{ old('tamanio', $download->tamanio) }}"
                               placeholder="Ej: 124 MB">
                    </div>
                </div>

                <div class="form-group">
                    <label for="archivo_url">URL de descarga</label>
                    <input type="url" id="archivo_url" name="archivo_url"
                           value="{{ old('archivo_url', $download->archivo_url) }}"
                           placeholder="https://ejemplo.com/archivo.zip">
                    <p class="form-hint">Deja vacío si el archivo aún no está disponible.</p>
                </div>

                <div class="form-group">
                    <label for="fecha_publicacion">Fecha de publicación</label>
                    <input type="date" id="fecha_publicacion" name="fecha_publicacion"
                           value="{{ old('fecha_publicacion', $download->fecha_publicacion?->format('Y-m-d')) }}">
                </div>

            </div>
        </div>

        <!-- Sidebar: ícono y estado -->
        <div style="display:flex;flex-direction:column;gap:1rem;">

            <div class="form-card">
                <div class="panel-card-header"><h3><i class="fas fa-icons"></i> Ícono</h3></div>
                <div class="form-card-body">
                    <div class="form-group">
                        <label for="icono">Clase de Font Awesome *</label>
                        <input type="text" id="icono" name="icono"
                               value="{{ old('icono', $download->icono ?? 'fas fa-file') }}"
                               placeholder="fas fa-download" required>
                        <p class="form-hint">Usa clases de <a href="https://fontawesome.com/icons" target="_blank" style="color:var(--a-accent)">Font Awesome 6</a></p>
                    </div>
                    <!-- Preview -->
                    <div class="icon-preview" id="iconPreview">
                        <i class="{{ old('icono', $download->icono ?? 'fas fa-file') }}"></i>
                        <span style="font-size:.82rem">Vista previa del ícono</span>
                    </div>
                    <!-- Sugerencias rápidas -->
                    <div style="margin-top:.8rem;">
                        <p style="font-size:.78rem;color:var(--a-text-muted);margin-bottom:.5rem;">Sugerencias:</p>
                        <div style="display:flex;flex-wrap:wrap;gap:.4rem;">
                            @foreach(['fas fa-download','fas fa-laptop-code','fas fa-sync-alt','fas fa-book','fas fa-code','fas fa-wrench','fas fa-database','fas fa-cash-register','fas fa-building','fas fa-user-friends','fas fa-shield-alt'] as $ic)
                            <button type="button"
                                    onclick="document.getElementById('icono').value='{{ $ic }}'; document.getElementById('iconPreview').querySelector('i').className='{{ $ic }}';"
                                    style="background:var(--a-bg-3);border:1px solid var(--a-border);border-radius:6px;
                                           padding:.3rem .5rem;cursor:pointer;color:var(--a-text-muted);font-size:.85rem;
                                           transition:all .2s"
                                    title="{{ $ic }}"
                                    onmouseover="this.style.borderColor='var(--a-accent)';this.style.color='var(--a-accent)'"
                                    onmouseout="this.style.borderColor='var(--a-border)';this.style.color='var(--a-text-muted)'">
                                <i class="{{ $ic }}"></i>
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="panel-card-header"><h3><i class="fas fa-toggle-on"></i> Estado</h3></div>
                <div class="form-card-body">
                    <div class="toggle-group">
                        <label class="toggle-switch">
                            <input type="checkbox" id="activo" name="activo" value="1"
                                   {{ old('activo', $download->activo ?? true) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                        <span class="toggle-label" id="activoLabel">
                            {{ old('activo', $download->activo ?? true) ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <p class="form-hint" style="margin-top:.6rem;">
                        Los archivos inactivos no aparecen en el sitio público.
                    </p>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-body">
                    <div class="form-actions" style="padding-top:0;border-top:none;flex-direction:column;">
                        <button type="submit" class="btn-admin-primary" style="width:100%">
                            <i class="fas fa-save"></i>
                            {{ $isEdit ? 'Guardar Cambios' : 'Crear Descarga' }}
                        </button>
                        <a href="{{ route('admin.downloads.index') }}"
                           class="btn-admin-secondary" style="width:100%;justify-content:center;">
                            Cancelar
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>

@endsection
