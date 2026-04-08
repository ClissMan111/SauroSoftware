@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', '<span>Dashboard</span>')

@section('content')

<div class="page-title">
    <h2>Dashboard</h2>
    <p>Bienvenido, {{ auth()->user()->name }}. Aquí tienes un resumen del sistema.</p>
</div>

<!-- Stats cards -->
<div class="stats-row">
    <div class="stats-card blue">
        <div class="stats-card-icon"><i class="fas fa-envelope"></i></div>
        <div class="stats-card-info">
            <span class="stats-card-value">{{ $stats['contacts_total'] }}</span>
            <span class="stats-card-label">Mensajes Totales</span>
        </div>
        @if($stats['contacts_nuevos'] > 0)
        <div class="stats-card-badge">{{ $stats['contacts_nuevos'] }} nuevos</div>
        @endif
    </div>

    <div class="stats-card purple">
        <div class="stats-card-icon"><i class="fas fa-ticket-alt"></i></div>
        <div class="stats-card-info">
            <span class="stats-card-value">{{ $stats['tickets_total'] }}</span>
            <span class="stats-card-label">Tickets Totales</span>
        </div>
        @if($stats['tickets_abiertos'] > 0)
        <div class="stats-card-badge">{{ $stats['tickets_abiertos'] }} abiertos</div>
        @endif
    </div>

    <div class="stats-card green">
        <div class="stats-card-icon"><i class="fas fa-download"></i></div>
        <div class="stats-card-info">
            <span class="stats-card-value">{{ number_format($stats['downloads_total']) }}</span>
            <span class="stats-card-label">Descargas Totales</span>
        </div>
        <div class="stats-card-badge">{{ $stats['downloads_activos'] }} activos</div>
    </div>

    <div class="stats-card orange">
        <div class="stats-card-icon"><i class="fas fa-paper-plane"></i></div>
        <div class="stats-card-info">
            <span class="stats-card-value">{{ $stats['newsletter_total'] }}</span>
            <span class="stats-card-label">Suscriptores</span>
        </div>
    </div>
</div>

<!-- Tablas recientes -->
<div class="dashboard-grid">

    <!-- Contactos recientes -->
    <div class="panel-card">
        <div class="panel-card-header">
            <h3><i class="fas fa-envelope"></i> Mensajes Recientes</h3>
            <a href="{{ route('admin.contacts.index') }}" class="panel-card-link">Ver todos</a>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Asunto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_contacts as $c)
                    <tr>
                        <td>
                            <a href="{{ route('admin.contacts.show', $c) }}">{{ $c->nombre }}</a>
                            <br><small style="color:var(--a-text-muted)">{{ $c->email }}</small>
                        </td>
                        <td>{{ $c->asunto }}</td>
                        <td><span class="badge badge-{{ $c->estado }}">{{ $c->estado_label }}</span></td>
                        <td style="white-space:nowrap">{{ $c->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-row">No hay mensajes aún</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tickets recientes -->
    <div class="panel-card">
        <div class="panel-card-header">
            <h3><i class="fas fa-ticket-alt"></i> Tickets Recientes</h3>
            <a href="{{ route('admin.tickets.index') }}" class="panel-card-link">Ver todos</a>
        </div>
        <div class="table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Asunto</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recent_tickets as $t)
                    <tr>
                        <td>
                            <a href="{{ route('admin.tickets.show', $t) }}" style="font-family:monospace;color:var(--a-accent-blue)">{{ $t->codigo }}</a>
                        </td>
                        <td>{{ Str::limit($t->asunto, 35) }}</td>
                        <td><span class="badge badge-prioridad-{{ $t->prioridad }}">{{ $t->prioridad_label }}</span></td>
                        <td><span class="badge badge-{{ $t->estado }}">{{ $t->estado_label }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="empty-row">No hay tickets aún</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
