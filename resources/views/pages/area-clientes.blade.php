@extends('layouts.app')

@section('title', 'Área de Clientes - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Área de Clientes</h1>
        <p>Accede a tu panel, soporte y descargas exclusivas</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Área de Clientes</span>
        </div>
    </div>
</section>

<section class="cliente-main">
    <div class="container">
        <div class="cliente-grid">

            <!-- Formulario de acceso -->
            <div class="login-card">
                <div class="login-header">
                    <div class="login-icon"><i class="fas fa-user-shield"></i></div>
                    <h2>Acceso de Clientes</h2>
                    <p>Ingresa con tus credenciales</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                <form id="loginForm" action="#" method="POST" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope"></i> Correo electrónico</label>
                        <input type="email" id="email" name="email" placeholder="tu@empresa.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock"></i> Contraseña</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" placeholder="••••••••" required>
                            <button type="button" class="toggle-pass" id="togglePassBtn" aria-label="Mostrar contraseña">
                                <i class="fas fa-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Recordarme
                        </label>
                        <a href="{{ url('/contacto') }}" class="forgot-link">¿Olvidaste tu contraseña?</a>
                    </div>
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Ingresar al Panel
                    </button>
                </form>

                <div class="login-footer">
                    <p>¿Aún no eres cliente? <a href="{{ url('/contacto') }}">Contáctanos</a></p>
                </div>
            </div>

            <!-- Info lateral -->
            <div class="cliente-info">
                <h2>¿Qué encontrarás aquí?</h2>
                <p>Tu área de clientes es tu centro de control exclusivo para gestionar todo lo relacionado con tu contrato y productos SauroSoftware.</p>

                <div class="info-features">
                    <div class="info-feature">
                        <div class="info-icon"><i class="fas fa-ticket-alt"></i></div>
                        <div>
                            <h4>Soporte prioritario</h4>
                            <p>Crea y sigue el estado de tus tickets de soporte en tiempo real</p>
                        </div>
                    </div>
                    <div class="info-feature">
                        <div class="info-icon"><i class="fas fa-download"></i></div>
                        <div>
                            <h4>Descargas exclusivas</h4>
                            <p>Accede a versiones, parches y manuales solo para clientes</p>
                        </div>
                    </div>
                    <div class="info-feature">
                        <div class="info-icon"><i class="fas fa-file-invoice"></i></div>
                        <div>
                            <h4>Facturación y contratos</h4>
                            <p>Consulta tus facturas y documentos de licencia</p>
                        </div>
                    </div>
                    <div class="info-feature">
                        <div class="info-icon"><i class="fas fa-chart-bar"></i></div>
                        <div>
                            <h4>Estado del sistema</h4>
                            <p>Monitoreo en tiempo real del estado de tus servicios</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Planes -->
<section class="planes-section">
    <div class="container">
        <div class="section-header">
            <h2>Planes de Soporte</h2>
            <p>Elige el nivel de soporte ideal para tu empresa</p>
        </div>
        <div class="planes-grid">
            <div class="plan-card">
                <div class="plan-header">
                    <span class="plan-badge">Básico</span>
                    <div class="plan-icon"><i class="fas fa-seedling"></i></div>
                    <div class="plan-price">$299<span>/año</span></div>
                </div>
                <ul class="plan-features">
                    <li><i class="fas fa-check"></i> Soporte por email</li>
                    <li><i class="fas fa-check"></i> Tiempo de respuesta 48h</li>
                    <li><i class="fas fa-check"></i> Acceso a actualizaciones</li>
                    <li><i class="fas fa-check"></i> Documentación completa</li>
                    <li class="disabled"><i class="fas fa-times"></i> Soporte 24/7</li>
                    <li class="disabled"><i class="fas fa-times"></i> Gerente de cuenta</li>
                </ul>
                <a href="{{ url('/contacto') }}" class="btn-plan">Contratar</a>
            </div>

            <div class="plan-card featured">
                <span class="plan-tag">Más popular</span>
                <div class="plan-header">
                    <span class="plan-badge">Profesional</span>
                    <div class="plan-icon"><i class="fas fa-rocket"></i></div>
                    <div class="plan-price">$799<span>/año</span></div>
                </div>
                <ul class="plan-features">
                    <li><i class="fas fa-check"></i> Soporte por email y teléfono</li>
                    <li><i class="fas fa-check"></i> Tiempo de respuesta 12h</li>
                    <li><i class="fas fa-check"></i> Acceso a actualizaciones</li>
                    <li><i class="fas fa-check"></i> Documentación completa</li>
                    <li><i class="fas fa-check"></i> Soporte 24/7</li>
                    <li class="disabled"><i class="fas fa-times"></i> Gerente de cuenta</li>
                </ul>
                <a href="{{ url('/contacto') }}" class="btn-plan">Contratar</a>
            </div>

            <div class="plan-card">
                <div class="plan-header">
                    <span class="plan-badge">Enterprise</span>
                    <div class="plan-icon"><i class="fas fa-building"></i></div>
                    <div class="plan-price">A consultar</div>
                </div>
                <ul class="plan-features">
                    <li><i class="fas fa-check"></i> Soporte multicanal</li>
                    <li><i class="fas fa-check"></i> Respuesta en 2h</li>
                    <li><i class="fas fa-check"></i> Actualizaciones prioritarias</li>
                    <li><i class="fas fa-check"></i> Documentación completa</li>
                    <li><i class="fas fa-check"></i> Soporte 24/7</li>
                    <li><i class="fas fa-check"></i> Gerente de cuenta dedicado</li>
                </ul>
                <a href="{{ url('/contacto') }}" class="btn-plan">Solicitar demo</a>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿Necesitas ayuda para ingresar?</h2>
            <p>Nuestro equipo de soporte te ayudará a recuperar tu acceso</p>
            <a href="{{ url('/soporte') }}" class="btn btn-primary">Ir a Soporte</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
document.getElementById('togglePassBtn').addEventListener('click', function () {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});
</script>
@endpush
