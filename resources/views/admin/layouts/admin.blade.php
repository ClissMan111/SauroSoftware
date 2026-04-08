<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') — SauroSoftware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="fas fa-chart-line"></i></div>
        <div>
            <span class="sidebar-logo-title">SauroSoftware</span>
            <span class="sidebar-logo-sub">Panel Admin</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Principal</div>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>

        <div class="nav-section-label">Gestión</div>
        <a href="{{ route('admin.contacts.index') }}"
           class="nav-item {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>
            <span>Contactos</span>
            @php $nuevos = \App\Models\Contact::where('estado','nuevo')->count() @endphp
            @if($nuevos > 0)
                <span class="nav-badge">{{ $nuevos }}</span>
            @endif
        </a>

        <a href="{{ route('admin.tickets.index') }}"
           class="nav-item {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
            <i class="fas fa-ticket-alt"></i>
            <span>Tickets</span>
            @php $abiertos = \App\Models\SupportTicket::where('estado','abierto')->count() @endphp
            @if($abiertos > 0)
                <span class="nav-badge">{{ $abiertos }}</span>
            @endif
        </a>

        <a href="{{ route('admin.downloads.index') }}"
           class="nav-item {{ request()->routeIs('admin.downloads.*') ? 'active' : '' }}">
            <i class="fas fa-download"></i>
            <span>Descargas</span>
        </a>

        <div class="nav-section-label">Sistema</div>
        <a href="{{ url('/') }}" class="nav-item" target="_blank">
            <i class="fas fa-globe"></i>
            <span>Ver Sitio Web</span>
            <i class="fas fa-external-link-alt" style="margin-left:auto;font-size:.7rem;opacity:.5;"></i>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="nav-item nav-logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </button>
        </form>
    </nav>

    <div class="sidebar-user">
        <div class="sidebar-user-avatar">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div>
            <p class="sidebar-user-name">{{ auth()->user()->name }}</p>
            <p class="sidebar-user-email">{{ auth()->user()->email }}</p>
        </div>
    </div>
</aside>

<!-- Overlay móvil -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Contenido principal -->
<div class="admin-main" id="adminMain">

    <!-- Top bar -->
    <header class="admin-topbar">
        <button class="topbar-toggle" id="sidebarToggle" aria-label="Menú">
            <i class="fas fa-bars"></i>
        </button>

        <div class="topbar-breadcrumb">
            @yield('breadcrumb', '<span>Dashboard</span>')
        </div>

        <div class="topbar-actions">
            <span class="topbar-time" id="topbarTime"></span>
            <a href="{{ url('/') }}" target="_blank" class="topbar-btn" title="Ver sitio">
                <i class="fas fa-globe"></i>
            </a>
        </div>
    </header>

    <!-- Alerts globales -->
    <div class="admin-alerts">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Contenido de la página -->
    <div class="admin-content">
        @yield('content')
    </div>

</div>

<script src="{{ asset('assets/js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
