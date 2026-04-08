@extends('layouts.app')

@section('title', 'Descargas - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Centro de Descargas</h1>
        <p>Software, actualizaciones y documentación disponibles</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Descargas</span>
        </div>
    </div>
</section>

<section class="downloads-section">
    <div class="container">

        <!-- Filtros -->
        <div class="downloads-categories">
            <button class="category-filter active" data-category="all">
                <i class="fas fa-th"></i> Todos
            </button>
            <button class="category-filter" data-category="software">
                <i class="fas fa-laptop-code"></i> Software
            </button>
            <button class="category-filter" data-category="updates">
                <i class="fas fa-sync-alt"></i> Actualizaciones
            </button>
            <button class="category-filter" data-category="docs">
                <i class="fas fa-file-alt"></i> Documentación
            </button>
            <button class="category-filter" data-category="tools">
                <i class="fas fa-tools"></i> Herramientas
            </button>
        </div>

        <!-- Grid de descargas desde BD -->
        <div class="downloads-grid">
            @forelse($downloads as $item)
            <div class="download-card" data-category="{{ $item->categoria }}">
                <div class="download-icon">
                    <i class="{{ $item->icono }}"></i>
                </div>
                <h3>{{ $item->nombre }}</h3>
                <span class="download-version">{{ $item->version }}</span>
                <p>{{ $item->descripcion }}</p>
                <div class="download-meta">
                    @if($item->tamanio)
                    <span class="download-size">
                        <i class="fas fa-hdd"></i> {{ $item->tamanio }}
                    </span>
                    @endif
                    @if($item->fecha_publicacion)
                    <span class="download-date">
                        <i class="fas fa-calendar"></i> {{ $item->fecha_publicacion->format('d M Y') }}
                    </span>
                    @endif
                    <span class="download-count">
                        <i class="fas fa-download"></i> {{ number_format($item->descargas_count) }}
                    </span>
                </div>
                <a href="{{ route('descargas.download', $item) }}"
                   class="btn-download"
                   data-id="{{ $item->id }}">
                    <i class="fas fa-download"></i> Descargar
                </a>
            </div>
            @empty
            <div class="empty-state" style="grid-column:1/-1;text-align:center;padding:4rem;">
                <i class="fas fa-inbox" style="font-size:4rem;color:var(--text-secondary);margin-bottom:1rem;display:block;"></i>
                <h3 style="color:var(--text-secondary);">No hay archivos disponibles aún</h3>
                <p style="color:var(--text-secondary);">Vuelve pronto para nuevas descargas</p>
            </div>
            @endforelse
        </div>

    </div>
</section>

<!-- Requisitos del sistema -->
<section class="requirements-section">
    <div class="container">
        <div class="section-header">
            <h2>Requisitos del Sistema</h2>
            <p>Asegúrate de cumplir con los requisitos mínimos</p>
        </div>
        <div class="requirements-grid">
            <div class="requirement-card">
                <h3><i class="fab fa-windows"></i> Windows</h3>
                <ul>
                    <li><i class="fas fa-check"></i> Windows 10/11 (64-bit)</li>
                    <li><i class="fas fa-check"></i> 4 GB RAM mínimo</li>
                    <li><i class="fas fa-check"></i> 500 MB espacio en disco</li>
                    <li><i class="fas fa-check"></i> Conexión a Internet</li>
                </ul>
            </div>
            <div class="requirement-card">
                <h3><i class="fab fa-apple"></i> macOS</h3>
                <ul>
                    <li><i class="fas fa-check"></i> macOS 11 Big Sur o superior</li>
                    <li><i class="fas fa-check"></i> 4 GB RAM mínimo</li>
                    <li><i class="fas fa-check"></i> 500 MB espacio en disco</li>
                    <li><i class="fas fa-check"></i> Conexión a Internet</li>
                </ul>
            </div>
            <div class="requirement-card">
                <h3><i class="fab fa-linux"></i> Linux</h3>
                <ul>
                    <li><i class="fas fa-check"></i> Ubuntu 20.04+ / CentOS 8+</li>
                    <li><i class="fas fa-check"></i> 4 GB RAM mínimo</li>
                    <li><i class="fas fa-check"></i> 500 MB espacio en disco</li>
                    <li><i class="fas fa-check"></i> Conexión a Internet</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿Necesitas ayuda con la instalación?</h2>
            <p>Nuestro equipo de soporte está disponible para asistirte</p>
            <a href="{{ url('/soporte') }}" class="btn btn-primary">Obtener Soporte</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// ── Filtro de categorías ──────────────────────────────────────────────────────
document.querySelectorAll('.category-filter').forEach(btn => {
    btn.addEventListener('click', function () {
        const cat = this.dataset.category;
        document.querySelectorAll('.category-filter').forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        document.querySelectorAll('.download-card').forEach(card => {
            card.style.display = (cat === 'all' || card.dataset.category === cat) ? 'block' : 'none';
        });
    });
});

// ── Animación del botón de descarga ──────────────────────────────────────────
document.querySelectorAll('.btn-download').forEach(btn => {
    btn.addEventListener('click', function (e) {
        // No prevenir: el enlace al controlador se ejecuta normalmente
        const orig = this.innerHTML;
        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Descargando...';
        this.style.pointerEvents = 'none';

        setTimeout(() => {
            this.innerHTML = '<i class="fas fa-check"></i> ¡Descargado!';
            this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
            setTimeout(() => {
                this.innerHTML = orig;
                this.style.background = '';
                this.style.pointerEvents = 'auto';
            }, 2000);
        }, 1500);
    });
});
</script>
@endpush
