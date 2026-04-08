@extends('admin.layouts.admin')
@section('title','Tickets')
@section('breadcrumb','<a href="'.route('admin.dashboard').'">Dashboard</a> / <span>Tickets</span>')

@section('content')

<div class="page-title">
    <div>
        <h2>Tickets de Soporte</h2>
        <p>Gestiona todas las solicitudes de soporte recibidas.</p>
    </div>
</div>

<!-- Filtros -->
<div class="panel-card" style="margin-bottom:1.2rem;">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Buscar por código, nombre o asunto...">
        </div>
        <div class="filter-group">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="abierto"    {{ request('estado')=='abierto'    ? 'selected':'' }}>Abierto</option>
                <option value="en_proceso" {{ request('estado')=='en_proceso' ? 'selected':'' }}>En Proceso</option>
                <option value="resuelto"   {{ request('estado')=='resuelto'   ? 'selected':'' }}>Resuelto</option>
                <option value="cerrado"    {{ request('estado')=='cerrado'    ? 'selected':'' }}>Cerrado</option>
            </select>
        </div>
        <div class="filter-group">
            <select name="prioridad">
                <option value="">Todas las prioridades</option>
                <option value="baja"    {{ request('prioridad')=='baja'    ? 'selected':'' }}>Baja</option>
                <option value="media"   {{ request('prioridad')=='media'   ? 'selected':'' }}>Media</option>
                <option value="alta"    {{ request('prioridad')=='alta'    ? 'selected':'' }}>Alta</option>
                <option value="critica" {{ request('prioridad')=='critica' ? 'selected':'' }}>Crítica</option>
            </select>
        </div>
        <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filtrar</button>
        @if(request()->hasAny(['search','estado','prioridad']))
            <a href="{{ route('admin.tickets.index') }}" class="btn-filter-clear">
                <i class="fas fa-times"></i> Limpiar
            </a>
        @endif
    </form>
</div>

<!-- Tabla -->
<div class="panel-card">
    <div class="table-wrapper">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre / Email</th>
                    <th>Empresa</th>
                    <th>Asunto</th>
                    <th>Canal</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                <tr>
                    <td>
                        <a href="{{ route('admin.tickets.show', $t) }}"
                           style="font-family:monospace;font-weight:600;color:var(--a-accent-2)">
                            {{ $t->codigo }}
                        </a>
                    </td>
                    <td>
                        <strong>{{ $t->nombre }}</strong>
                        <br><small style="color:var(--a-text-muted)">{{ $t->email }}</small>
                    </td>
                    <td>{{ $t->empresa ?: '—' }}</td>
                    <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                        {{ $t->asunto }}
                    </td>
                    <td>
                        <span style="text-transform:capitalize">{{ $t->canal }}</span>
                    </td>
                    <td>
                        <span class="badge badge-prioridad-{{ $t->prioridad }}">
                            {{ $t->prioridad_label }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $t->estado }}">{{ $t->estado_label }}</span>
                    </td>
                    <td style="white-space:nowrap">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.tickets.show', $t) }}"
                               class="action-btn view" title="Ver ticket">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.tickets.destroy', $t) }}"
                                  onsubmit="return confirm('¿Eliminar el ticket {{ $t->codigo }}?')">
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
                        <i class="fas fa-ticket-alt" style="font-size:2rem;display:block;margin-bottom:.5rem;opacity:.3"></i>
                        No hay tickets que mostrar
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
    <div class="pagination-wrapper">
        {{ $tickets->links() }}
    </div>
    @endif
</div>

@endsection
