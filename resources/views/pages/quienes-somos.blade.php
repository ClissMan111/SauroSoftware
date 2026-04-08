@extends('layouts.app')

@section('title', 'Quiénes Somos - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Quiénes Somos</h1>
        <p>Conoce la historia y el equipo detrás de SauroSoftware</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Quiénes Somos</span>
        </div>
    </div>
</section>

<section class="about-content">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <h2>Nuestra Historia</h2>
                <p>
                    Fundada en 2014, <strong>SauroSoftware</strong> nació de la visión de un grupo de ingenieros apasionados por la tecnología y el desarrollo de software. Comenzamos como un pequeño equipo de tres personas trabajando desde Cochabamba, Bolivia.
                </p>
                <p>
                    A lo largo de los años, hemos crecido hasta convertirnos en una empresa líder en soluciones tecnológicas, sirviendo a más de 95 clientes satisfechos y completando más de 150 proyectos exitosos en diversos sectores industriales.
                </p>
                <p>
                    Nuestro compromiso con la excelencia, la innovación constante y el servicio al cliente nos ha permitido establecernos como referentes en el desarrollo de software personalizado y soporte técnico empresarial.
                </p>

                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-year">2014</div>
                        <h4>Fundación</h4>
                        <p>Inicio de operaciones con 3 empleados</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2017</div>
                        <h4>Expansión</h4>
                        <p>Apertura de nueva oficina y 15 empleados</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2020</div>
                        <h4>Certificaciones</h4>
                        <p>ISO 9001 y expansión a mercados internacionales</p>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-year">2024</div>
                        <h4>Líder del Mercado</h4>
                        <p>Más de 150 proyectos completados exitosamente</p>
                    </div>
                </div>
            </div>

            <div class="about-image">
                <div class="image-card">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stats-mini">
                    <div class="stat-mini">
                        <h3>10+</h3>
                        <p>Años de experiencia</p>
                    </div>
                    <div class="stat-mini">
                        <h3>95+</h3>
                        <p>Clientes felices</p>
                    </div>
                    <div class="stat-mini">
                        <h3>150+</h3>
                        <p>Proyectos completados</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mission-vision">
    <div class="container">
        <div class="mv-grid">
            <div class="mv-card">
                <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
                <h3>Nuestra Misión</h3>
                <p>Proporcionar soluciones tecnológicas innovadoras y personalizadas que impulsen el crecimiento y la eficiencia de nuestros clientes, mediante el uso de las mejores prácticas de desarrollo de software y un servicio de soporte técnico excepcional.</p>
            </div>
            <div class="mv-card">
                <div class="mv-icon"><i class="fas fa-eye"></i></div>
                <h3>Nuestra Visión</h3>
                <p>Ser la empresa de tecnología más confiable y reconocida en América Latina, liderando la transformación digital de empresas de todos los tamaños con soluciones innovadoras que marquen la diferencia en el mercado.</p>
            </div>
            <div class="mv-card">
                <div class="mv-icon"><i class="fas fa-heart"></i></div>
                <h3>Nuestros Valores</h3>
                <ul class="values-list">
                    <li><i class="fas fa-check"></i> Innovación constante</li>
                    <li><i class="fas fa-check"></i> Compromiso con la calidad</li>
                    <li><i class="fas fa-check"></i> Transparencia y honestidad</li>
                    <li><i class="fas fa-check"></i> Trabajo en equipo</li>
                    <li><i class="fas fa-check"></i> Responsabilidad social</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="team-section">
    <div class="container">
        <div class="section-header">
            <h2>Nuestro Equipo</h2>
            <p>Profesionales altamente capacitados dedicados a tu éxito</p>
        </div>
        <div class="team-grid">
            <div class="team-member">
                <div class="member-image"><i class="fas fa-user-tie"></i></div>
                <h4>Por completar</h4>
                <p class="member-role">CEO & Fundador</p>
                <p class="member-bio">15 años de experiencia en desarrollo de software empresarial</p>
            </div>
            <div class="team-member">
                <div class="member-image"><i class="fas fa-user-tie"></i></div>
                <h4>Por completar</h4>
                <p class="member-role">CTO</p>
                <p class="member-bio">Especialista en arquitectura de software y cloud computing</p>
            </div>
            <div class="team-member">
                <div class="member-image"><i class="fas fa-user-tie"></i></div>
                <h4>Por completar</h4>
                <p class="member-role">Director de Desarrollo</p>
                <p class="member-bio">Experto en metodologías ágiles y gestión de proyectos</p>
            </div>
            <div class="team-member">
                <div class="member-image"><i class="fas fa-user-tie"></i></div>
                <h4>Por completar</h4>
                <p class="member-role">Gerente de Soporte</p>
                <p class="member-bio">Certificada en ITIL y gestión de servicios TI</p>
            </div>
        </div>
    </div>
</section>

<section class="certifications">
    <div class="container">
        <div class="section-header">
            <h2>Certificaciones y Reconocimientos</h2>
            <p>Comprometidos con los más altos estándares de calidad</p>
        </div>
        <div class="cert-grid">
            <div class="cert-card">
                <i class="fas fa-certificate"></i>
                <h4>ISO 9001:2015</h4>
                <p>Gestión de Calidad</p>
            </div>
            <div class="cert-card">
                <i class="fas fa-shield-alt"></i>
                <h4>ISO 27001</h4>
                <p>Seguridad de la Información</p>
            </div>
            <div class="cert-card">
                <i class="fas fa-award"></i>
                <h4>Microsoft Partner</h4>
                <p>Socio Certificado</p>
            </div>
            <div class="cert-card">
                <i class="fas fa-trophy"></i>
                <h4>AWS Partner</h4>
                <p>Amazon Web Services</p>
            </div>
        </div>
    </div>
</section>

@endsection
