@extends('admin.layouts.admin')
@section('title','Contactos')
@section('breadcrumb','<a href="'.route('admin.dashboard').'">Dashboard</a> / <span>Contactos</span>')

@section('content')

<div class="page-title">
    <h2>Mensajes de Contacto</h2>
    <p>Gestiona todos los mensajes recibidos a través del formulario de contacto.</p>
</div>

<!-- Filtros -->
<div class="panel-card" style="margin-bottom:1.5rem;">
    <form method="GET" class="filter-form">
        <div class="filter-group">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Buscar por nombre, email o asunto...">
        </div>
        <div class="filter-group">
            <select name="estado">
                <option value="">Todos los estados</option>
                <option value="nuevo"      {{ request('estado')=='nuevo'      ? 'selected':'' }}>Nuevo</option>
                <option value="en_proceso" {{ request('estado')=='en_proceso' ? 'selected':'' }}>En Proceso</option>
                <option value="respondido" {{ request('estado')=='respondido' ? 'selected':'' }}>Respondido</option>
                <option value="cerrado"    {{ request('estado')=='cerrado'    ? 'selected':'' }}>Cerrado</option>
            </select>
        </div>
        <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filtrar</button>
        @if(request()->hasAny(['search','estado']))
        <a href="{{ route('admin.contacts.index') }}" class="btn-filter-clear">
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
                    <th>#</th>
                    <th>Nombre / Email</th>
                    <th>Empresa</th>
                    <th>Asunto</th>
                    <th>Presupuesto</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $c)
                <tr class="{{ $c->estado === 'nuevo' ? 'row-highlight' : '' }}">
                    <td style="font-family:monospace;color:var(--a-text-muted)">#{{ $c->id }}</td>
                    <td>
                        <strong>{{ $c->nombre }}</strong>
                        <br><small style="color:var(--a-text-muted)">{{ $c->email }}</small>
                    </td>
                    <td>{{ $c->empresa ?: '—' }}</td>
                    <td>{{ $c->asunto }}</td>
                    <td>{{ $c->presupuesto ?: '—' }}</td>
                    <td><span class="badge badge-{{ $c->estado }}">{{ $c->estado_label }}</span></td>
                    <td style="white-space:nowrap">{{ $c->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('admin.contacts.show', $c) }}" class="action-btn view" title="Ver">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.contacts.destroy', $c) }}"
                                  onsubmit="return confirm('¿Eliminar este mensaje?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="action-btn delete" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="empty-row">No hay mensajes que mostrar</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($contacts->hasPages())
    <div class="pagination-wrapper">
        {{ $contacts->links() }}
    </div>
    @endif
</div>

@endsection
