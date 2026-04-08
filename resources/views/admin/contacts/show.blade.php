@extends('admin.layouts.admin')
@section('title','Contacto #'.$contact->id)
@section('breadcrumb','<a href="'.route('admin.dashboard').'">Dashboard</a> / <a href="'.route('admin.contacts.index').'">Contactos</a> / <span>#'.$contact->id.'</span>')

@section('content')

<div class="page-title">
    <h2>Mensaje de {{ $contact->nombre }}</h2>
    <a href="{{ route('admin.contacts.index') }}" class="btn-back">
        <i class="fas fa-arrow-left"></i> Volver
    </a>
</div>

<div class="detail-grid">

    <!-- Mensaje -->
    <div class="panel-card">
        <div class="panel-card-header">
            <h3><i class="fas fa-envelope-open"></i> Contenido del Mensaje</h3>
            <span class="badge badge-{{ $contact->estado }}">{{ $contact->estado_label }}</span>
        </div>
        <div class="detail-body">
            <div class="detail-field">
                <span class="detail-label">Asunto</span>
                <span class="detail-value">{{ $contact->asunto }}</span>
            </div>
            @if($contact->presupuesto)
            <div class="detail-field">
                <span class="detail-label">Presupuesto</span>
                <span class="detail-value">{{ $contact->presupuesto }}</span>
            </div>
            @endif
            <div class="detail-field full">
                <span class="detail-label">Mensaje</span>
                <div class="detail-message">{{ $contact->mensaje }}</div>
            </div>
        </div>
    </div>

    <!-- Datos del contacto + acciones -->
    <div class="detail-sidebar">

        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-user"></i> Datos del Remitente</h3></div>
            <div class="detail-body">
                <div class="detail-field full">
                    <span class="detail-label">Nombre</span>
                    <span class="detail-value">{{ $contact->nombre }}</span>
                </div>
                <div class="detail-field full">
                    <span class="detail-label">Email</span>
                    <a href="mailto:{{ $contact->email }}" class="detail-link">{{ $contact->email }}</a>
                </div>
                <div class="detail-field full">
                    <span class="detail-label">Teléfono</span>
                    <a href="tel:{{ $contact->telefono }}" class="detail-link">{{ $contact->telefono }}</a>
                </div>
                @if($contact->empresa)
                <div class="detail-field full">
                    <span class="detail-label">Empresa</span>
                    <span class="detail-value">{{ $contact->empresa }}</span>
                </div>
                @endif
                <div class="detail-field full">
                    <span class="detail-label">Recibido</span>
                    <span class="detail-value">{{ $contact->created_at->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Cambiar estado -->
        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-tag"></i> Cambiar Estado</h3></div>
            <div class="detail-body">
                <form method="POST" action="{{ route('admin.contacts.estado', $contact) }}">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <select name="estado" class="admin-select">
                            @foreach(['nuevo'=>'Nuevo','en_proceso'=>'En Proceso','respondido'=>'Respondido','cerrado'=>'Cerrado'] as $val => $label)
                            <option value="{{ $val }}" {{ $contact->estado === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn-admin-primary" style="width:100%">
                        <i class="fas fa-save"></i> Guardar Estado
                    </button>
                </form>
            </div>
        </div>

        <!-- Acciones rápidas -->
        <div class="panel-card">
            <div class="panel-card-header"><h3><i class="fas fa-bolt"></i> Acciones</h3></div>
            <div class="detail-body" style="display:flex;flex-direction:column;gap:.8rem;">
                <a href="mailto:{{ $contact->email }}" class="btn-admin-primary">
                    <i class="fas fa-reply"></i> Responder por Email
                </a>
                <form method="POST" action="{{ route('admin.contacts.destroy', $contact) }}"
                      onsubmit="return confirm('¿Eliminar este mensaje permanentemente?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin-danger" style="width:100%">
                        <i class="fas fa-trash"></i> Eliminar Mensaje
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
