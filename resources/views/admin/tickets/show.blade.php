@extends('admin.layouts.admin')
@section('title', 'Ticket '.$ticket->codigo)
@section('breadcrumb',
    '<a href="'.route('admin.dashboard').'">Dashboard</a> / '.
    '<a href="'.route('admin.tickets.index').'">Tickets</a> / '.
    '<span>'.$ticket->codigo.'</span>'
)

@section('content')

<div class="page-title">
    <div>
        <h2>Ticket {{ $ticket->codigo }}</h2>
        <p>Creado el {{ $ticket->created_at->format('d/m/Y \a\l\a\s H:i') }}</p>
    </div>
    <a href="{{ route('admin.tickets.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="detail-grid">

    <!-- Descripción del ticket -->
    <div>
        <div class="panel-card">
            <div class="panel-card-header">
                <h3><i class="fas fa-ticket-alt"></i> Detalle del Ticket</h3>
                <div style="display:flex;gap:.6rem;align-items:center;">
                    <span class="badge badge-prioridad-{{ $ticket->prioridad }}">{{ $ticket->prioridad_label }}</span>
                    <span class="badge badge-{{ $ticket->estado }}">{{ $ticket->estado_label }}</span>
                </div>
            </div>
            <div class="detail-body">
                <div class="detail-field">
                    <span class="detail-label">Asunto</span>
                    <span class="detail-value" style="font-size:1.05rem;font-weight:600;">{{ $ticket->asunto }}</span>
                </div>
                <div class="detail-field">
                    <span class="detail-label">Canal de entrada</span>
                    <span class="detail-value" style="text-transform:capitalize">
                        <i class="fas fa-{{ $ticket->canal === 'email' ? 'envelope' : ($ticket->canal === 'telefono' ? 'phone' : ($ticket->canal === 'chat' ? 'comments' : 'ticket-alt')) }}"
                           style="color:var(--a-accent);margin-right:.4rem;"></i>
                        {{ ucfirst($ticket->canal) }}
                    </span>
                </div>
                <div class="detail-field full">
                    <span class="detail-label">Descripción del problema</span>
                    <div class="detail-message">{{ $ticket->descripcion }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="detail-sidebar">

        <!-- Datos del cliente -->
        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-user"></i> Datos del Cliente</h3></div>
            <div class="detail-body">
                <div class="detail-field full">
                    <span class="detail-label">Nombre</span>
                    <span class="detail-value">{{ $ticket->nombre }}</span>
                </div>
                <div class="detail-field full">
                    <span class="detail-label">Email</span>
                    <a href="mailto:{{ $ticket->email }}" class="detail-link">{{ $ticket->email }}</a>
                </div>
                @if($ticket->empresa)
                <div class="detail-field full">
                    <span class="detail-label">Empresa</span>
                    <span class="detail-value">{{ $ticket->empresa }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Actualizar estado y prioridad -->
        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-sliders-h"></i> Actualizar Ticket</h3></div>
            <div class="detail-body">
                <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label>Estado</label>
                        <select name="estado" class="admin-select">
                            @foreach(['abierto'=>'Abierto','en_proceso'=>'En Proceso','resuelto'=>'Resuelto','cerrado'=>'Cerrado'] as $v => $l)
                            <option value="{{ $v }}" {{ $ticket->estado === $v ? 'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prioridad</label>
                        <select name="prioridad" class="admin-select">
                            @foreach(['baja'=>'Baja','media'=>'Media','alta'=>'Alta','critica'=>'Crítica'] as $v => $l)
                            <option value="{{ $v }}" {{ $ticket->prioridad === $v ? 'selected':'' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-admin-primary" style="width:100%">
                        <i class="fas fa-save"></i> Guardar Cambios
                    </button>
                </form>
            </div>
        </div>

        <!-- Acciones -->
        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-bolt"></i> Acciones Rápidas</h3></div>
            <div class="detail-body" style="display:flex;flex-direction:column;gap:.7rem;">
                <a href="mailto:{{ $ticket->email }}?subject=Re: {{ $ticket->asunto }} [{{ $ticket->codigo }}]"
                   class="btn-admin-primary">
                    <i class="fas fa-reply"></i> Responder por Email
                </a>
                <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}"
                      onsubmit="return confirm('¿Eliminar el ticket {{ $ticket->codigo }} permanentemente?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin-danger" style="width:100%">
                        <i class="fas fa-trash"></i> Eliminar Ticket
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
