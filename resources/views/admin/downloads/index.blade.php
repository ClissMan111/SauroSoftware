@extends('admin.layouts.admin')
@section('title','Descargas')
@section('breadcrumb','<a href="'.route('admin.dashboard').'">Dashboard</a> / <span>Descargas</span>')

@section('content')

<div class="page-title">
    <div>
        <h2>Gestión de Descargas</h2>
        <p>Administra los archivos disponibles en el centro de descargas.</p>
    </div>
    <a href="{{ route('admin.downloads.create') }}" class="btn-admin-primary">
        <i class="fas fa-plus"></i> Nueva Descarga
    </a>
</div>

<div class="panel-card">
    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Ícono</th>
                    <th>Nombre</th>
                    <th>Versión</th>
                    <th>Categoría</th>
                    <th>Tamaño</th>
                    <th>Descargas</th>
                    <th>Publicado</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($downloads as $d)
                <tr>
                    <td>
                        <div style="width:40px;height:40px;background:var(--a-grad);border-radius:8px;
                                    display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;">
                            <i class="{{ $d->icono }}"></i>
                        </div>
                    </td>
                    <td>
                        <strong>{{ $d->nombre }}</strong>
                        @if($d->archivo_url)
                            <br><small style="color:var(--a-text-muted)">
                                <i class="fas fa-link"></i> Con enlace
                            </small>
                        @endif
                    </td>
                    <td style="font-size:.85rem;color:var(--a-text-muted)">{{ $d->version }}</td>
                    <td><span class="badge badge-en_proceso">{{ $d->categoria_label }}</span></td>
                    <td>{{ $d->tamanio ?: '—' }}</td>
                    <td>
                        <span style="font-weight:600;color:var(--a-accent)">
                            {{ number_format($d->descargas_count) }}
                        </span>
                    </td>
                    <td style="white-space:nowrap;font-size:.85rem">
                        {{ $d->fecha_publicacion ? $d->fecha_publicacion->format('d/m/Y') : '—' }}
                    </td>
                    <td>
                        <span class="badge {{ $d->activo ? 'badge-activo' : 'badge-inactivo' }}">
                            {{ $d->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.downloads.edit', $d) }}"
                               class="action-btn" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form method="POST" action="{{ route('admin.downloads.toggle', $d) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="action-btn {{ $d->activo ? '' : 'success' }}"
                                        title="{{ $d->activo ? 'Desactivar' : 'Activar' }}">
                                    <i class="fas fa-{{ $d->activo ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.downloads.destroy', $d) }}"
                                  onsubmit="return confirm('¿Eliminar {{ $d->nombre }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn delete" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="empty-row">
                        <i class="fas fa-download" style="font-size:2rem;display:block;margin-bottom:.5rem;opacity:.3"></i>
                        No hay descargas registradas
                        <br>
                        <a href="{{ route('admin.downloads.create') }}"
                           style="color:var(--a-accent);margin-top:.5rem;display:inline-block;">
                            Crear la primera
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($downloads->hasPages())
    <div class="pagination-wrapper">
        {{ $downloads->links() }}
    </div>
    @endif
</div>

@endsection
