@extends('layouts.app')

@section('title', 'Servicios - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Nuestros Servicios</h1>
        <p>Soluciones tecnológicas completas para tu empresa</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Servicios</span>
        </div>
    </div>
</section>

<section class="services-list">
    <div class="container">

        <!-- Servicio 1 -->
        <div class="service-item">
            <div class="service-content">
                <div class="service-header">
                    <div class="service-number-big">01</div>
                    <div>
                        <h2>Desarrollo de Software a Medida</h2>
                        <p class="service-subtitle">Aplicaciones personalizadas para tu negocio</p>
                    </div>
                </div>
                <p class="service-description">
                    Creamos aplicaciones web, móviles y de escritorio completamente personalizadas según tus requerimientos específicos.
                </p>
                <div class="service-features-grid">
                    <div class="feature-item">
                        <i class="fas fa-desktop"></i>
                        <h4>Aplicaciones Web</h4>
                        <p>Plataformas web responsive</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-mobile-alt"></i>
                        <h4>Apps Móviles</h4>
                        <p>iOS y Android</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-window-restore"></i>
                        <h4>Software Desktop</h4>
                        <p>Aplicaciones multiplataforma</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-cogs"></i>
                        <h4>Sistemas ERP/CRM</h4>
                        <p>Gestión empresarial</p>
                    </div>
                </div>
                <div class="service-pricing">
                    <span class="price-tag">Desde $2,500 USD</span>
                    <a href="{{ url('/contacto') }}" class="btn btn-primary">Solicitar Cotización</a>
                </div>
            </div>
        </div>

        <!-- Servicio 2 -->
        <div class="service-item">
            <div class="service-content">
                <div class="service-header">
                    <div class="service-number-big">02</div>
                    <div>
                        <h2>Soporte Técnico Empresarial</h2>
                        <p class="service-subtitle">Asistencia profesional 24/7</p>
                    </div>
                </div>
                <p class="service-description">
                    Mantenemos tus sistemas funcionando óptimamente con nuestro servicio de soporte técnico integral. Ofrecemos mantenimiento preventivo, resolución de incidencias, actualizaciones y monitoreo constante de tu infraestructura tecnológica.
                </p>
                <div class="service-features-grid">
                    <div class="feature-item">
                        <i class="fas fa-clock"></i>
                        <h4>Soporte 24/7</h4>
                        <p>Disponibles en todo momento</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-tools"></i>
                        <h4>Mantenimiento</h4>
                        <p>Preventivo y correctivo</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-laptop"></i>
                        <h4>Asistencia Remota</h4>
                        <p>Resolución rápida a distancia</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-chart-line"></i>
                        <h4>Monitoreo</h4>
                        <p>Supervisión proactiva de sistemas</p>
                    </div>
                </div>
                <div class="service-pricing">
                    <span class="price-tag">Desde $500 USD/mes</span>
                    <a href="{{ url('/contacto') }}" class="btn btn-primary">Contratar Servicio</a>
                </div>
            </div>
        </div>

        <!-- Servicio 3 -->
        <div class="service-item">
            <div class="service-content">
                <div class="service-header">
                    <div class="service-number-big">03</div>
                    <div>
                        <h2>Soluciones Cloud</h2>
                        <p class="service-subtitle">Infraestructura en la nube</p>
                    </div>
                </div>
                <p class="service-description">
                    Migramos y gestionamos tu infraestructura en servicios cloud como AWS, Azure o Google Cloud. Optimizamos costos, mejoramos la escalabilidad y garantizamos la seguridad de tus datos con las mejores prácticas de la industria.
                </p>
                <div class="service-features-grid">
                    <div class="feature-item">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <h4>Migración Cloud</h4>
                        <p>Transición segura a la nube</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-server"></i>
                        <h4>Infraestructura</h4>
                        <p>Gestión AWS/Azure/GCP</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Seguridad</h4>
                        <p>Protección de datos en la nube</p>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-dollar-sign"></i>
                        <h4>Optimización</h4>
                        <p>Reducción de costos cloud</p>
                    </div>
                </div>
                <div class="service-pricing">
                    <span class="price-tag">Desde $800 USD/mes</span>
                    <a href="{{ url('/contacto') }}" class="btn btn-primary">Consultar</a>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Proceso -->
<section class="process-section">
    <div class="container">
        <div class="section-header">
            <h2>Nuestro Proceso de Trabajo</h2>
            <p>Metodología probada para garantizar el éxito de tu proyecto</p>
        </div>
        <div class="process-timeline">
            <div class="process-step">
                <div class="process-icon"><i class="fas fa-comments"></i></div>
                <h3>1. Consulta Inicial</h3>
                <p>Entendemos tus necesidades y objetivos</p>
            </div>
            <div class="process-step">
                <div class="process-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                <h3>2. Propuesta</h3>
                <p>Te enviamos cotización detallada</p>
            </div>
            <div class="process-step">
                <div class="process-icon"><i class="fas fa-handshake"></i></div>
                <h3>3. Contrato</h3>
                <p>Formalizamos el acuerdo</p>
            </div>
            <div class="process-step">
                <div class="process-icon"><i class="fas fa-code"></i></div>
                <h3>4. Desarrollo</h3>
                <p>Creamos tu solución</p>
            </div>
            <div class="process-step">
                <div class="process-icon"><i class="fas fa-rocket"></i></div>
                <h3>5. Entrega</h3>
                <p>Lanzamos tu proyecto</p>
            </div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿Listo para comenzar tu proyecto?</h2>
            <p>Contáctanos hoy y recibe una consulta gratuita</p>
            <a href="{{ url('/contacto') }}" class="btn btn-primary">Solicitar Cotización Gratis</a>
        </div>
    </div>
</section>

@endsection
