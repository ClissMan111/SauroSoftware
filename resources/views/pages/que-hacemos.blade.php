@extends('layouts.app')

@section('title', 'Qué Hacemos - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Qué Hacemos</h1>
        <p>Soluciones tecnológicas integrales para tu empresa</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Qué Hacemos</span>
        </div>
    </div>
</section>

<section class="what-we-do">
    <div class="container">
        <div class="intro-text">
            <h2>Nuestra Especialidad</h2>
            <p>
                En SauroSoftware nos especializamos en crear soluciones tecnológicas personalizadas que se adaptan perfectamente a las necesidades de cada cliente.
                Desde el desarrollo de software a medida hasta el soporte técnico integral, nos comprometemos a impulsar el crecimiento de tu negocio mediante la tecnología.
            </p>
        </div>

        <div class="services-detailed">
            <div class="service-detail reverse">
                <div class="service-icon-large"><i class="fas fa-headset"></i></div>
                <div class="service-info">
                    <h3>Soporte Técnico Empresarial</h3>
                    <p>
                        Ofrecemos soporte técnico profesional 24/7 para mantener tus sistemas funcionando sin interrupciones.
                        Nuestro equipo de expertos está siempre disponible para resolver cualquier problema técnico.
                    </p>
                    <ul class="features-list">
                        <li><i class="fas fa-check-circle"></i> Soporte 24/7/365</li>
                        <li><i class="fas fa-check-circle"></i> Mantenimiento Preventivo</li>
                        <li><i class="fas fa-check-circle"></i> Resolución Remota</li>
                        <li><i class="fas fa-check-circle"></i> Actualización de Sistemas</li>
                        <li><i class="fas fa-check-circle"></i> Monitoreo Proactivo</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="technologies">
    <div class="container">
        <div class="section-header">
            <h2>Tecnologías que Utilizamos</h2>
            <p>Trabajamos con las herramientas más avanzadas del mercado</p>
        </div>
        <div class="tech-categories">
            <div class="tech-category">
                <h3><i class="fas fa-laptop-code"></i> Frontend</h3>
                <div class="tech-list">
                    <span class="tech-badge">React</span>
                    <span class="tech-badge">Angular</span>
                    <span class="tech-badge">Vue.js</span>
                    <span class="tech-badge">TypeScript</span>
                    <span class="tech-badge">HTML5/CSS3</span>
                </div>
            </div>
            <div class="tech-category">
                <h3><i class="fas fa-server"></i> Backend</h3>
                <div class="tech-list">
                    <span class="tech-badge">Node.js</span>
                    <span class="tech-badge">Python</span>
                    <span class="tech-badge">.NET Core</span>
                    <span class="tech-badge">Java</span>
                    <span class="tech-badge">PHP / Laravel</span>
                </div>
            </div>
            <div class="tech-category">
                <h3><i class="fas fa-mobile-alt"></i> Mobile</h3>
                <div class="tech-list">
                    <span class="tech-badge">React Native</span>
                    <span class="tech-badge">Flutter</span>
                    <span class="tech-badge">Swift</span>
                    <span class="tech-badge">Kotlin</span>
                    <span class="tech-badge">Xamarin</span>
                </div>
            </div>
            <div class="tech-category">
                <h3><i class="fas fa-database"></i> Bases de Datos</h3>
                <div class="tech-list">
                    <span class="tech-badge">PostgreSQL</span>
                    <span class="tech-badge">MongoDB</span>
                    <span class="tech-badge">MySQL</span>
                    <span class="tech-badge">Redis</span>
                    <span class="tech-badge">Oracle</span>
                </div>
            </div>
            <div class="tech-category">
                <h3><i class="fas fa-cloud"></i> Cloud & DevOps</h3>
                <div class="tech-list">
                    <span class="tech-badge">AWS</span>
                    <span class="tech-badge">Azure</span>
                    <span class="tech-badge">Docker</span>
                    <span class="tech-badge">Kubernetes</span>
                    <span class="tech-badge">CI/CD</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="industries">
    <div class="container">
        <div class="section-header">
            <h2>Industrias que Servimos</h2>
            <p>Experiencia en diversos sectores empresariales</p>
        </div>
        <div class="industries-grid">
            <div class="industry-card"><i class="fas fa-hospital"></i><h4>Salud</h4></div>
            <div class="industry-card"><i class="fas fa-graduation-cap"></i><h4>Educación</h4></div>
            <div class="industry-card"><i class="fas fa-shopping-cart"></i><h4>Retail</h4></div>
            <div class="industry-card"><i class="fas fa-industry"></i><h4>Manufactura</h4></div>
            <div class="industry-card"><i class="fas fa-money-bill-wave"></i><h4>Finanzas</h4></div>
            <div class="industry-card"><i class="fas fa-hotel"></i><h4>Hospitalidad</h4></div>
            <div class="industry-card"><i class="fas fa-truck"></i><h4>Logística</h4></div>
            <div class="industry-card"><i class="fas fa-building"></i><h4>Gobierno</h4></div>
        </div>
    </div>
</section>

@endsection
