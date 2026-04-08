@extends('layouts.app')

@section('title', 'SauroSoftware - Innovación Tecnológica')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-text">
            <h1>ERP Empresarial Potente y Completo.<br>Transformamos Ideas en Soluciones Digitales</h1>
            <p>Potencia el crecimiento de tu negocio con Kmaleon, nuestro sistema ERP completo con módulos adaptados a tus necesidades: contabilidad, almacenes, planillas, ventas, facturación y más.</p>
            <div class="cta-buttons">
                <a href="{{ url('/contacto') }}" class="btn btn-primary">Agenda una Demo</a>
                <a href="{{ url('/servicios') }}" class="btn btn-secondary">Nuestros Servicios</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="kmaleon-dashboard">
                <div class="dashboard-header">
                    <div class="dashboard-logo">
                        <div class="kmaleon-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <span>Kmaleon ERP</span>
                    </div>
                    <div class="dashboard-modules">
                        <div class="module-badge"><i class="fas fa-box"></i><span>Almacenes</span></div>
                        <div class="module-badge"><i class="fas fa-table"></i><span>Planillas</span></div>
                        <div class="module-badge"><i class="fas fa-credit-card"></i><span>Contabilidad</span></div>
                        <div class="module-badge"><i class="fas fa-shopping-cart"></i><span>Ventas</span></div>
                        <div class="module-badge"><i class="fas fa-file-invoice"></i><span>Facturación</span></div>
                    </div>
                </div>

                <div class="dashboard-stats">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-arrow-trend-up"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Ingresos del Mes</span>
                            <span class="stat-value" data-target="1150">0</span>
                            <span class="stat-trend positive"><i class="fas fa-arrow-up"></i> +12.5%</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                            <i class="fas fa-arrow-trend-down"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Gastos Operativos</span>
                            <span class="stat-value" data-target="320">0</span>
                            <span class="stat-trend negative"><i class="fas fa-arrow-down"></i> -8.3%</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            <i class="fas fa-sack-dollar"></i>
                        </div>
                        <div class="stat-info">
                            <span class="stat-label">Ganancia Neta</span>
                            <span class="stat-value" data-target="830">0</span>
                            <span class="stat-trend positive"><i class="fas fa-arrow-up"></i> +18.7%</span>
                        </div>
                    </div>
                </div>

                <div class="dashboard-chart">
                    <div class="chart-header">
                        <div>
                            <span class="chart-title">Rendimiento Anual</span>
                            <span class="chart-subtitle">Comparativa mensual 2025</span>
                        </div>
                        <div class="chart-legend">
                            <span class="legend-item">
                                <span class="legend-dot" style="background: var(--gradient-2);"></span>
                                Ingresos
                            </span>
                        </div>
                    </div>
                    <div class="chart-container">
                        <div class="chart-bars">
                            <div class="bar" style="height:45%" data-value="450" data-month="Ene"><div class="bar-tooltip">$450K</div></div>
                            <div class="bar" style="height:55%" data-value="550" data-month="Feb"><div class="bar-tooltip">$550K</div></div>
                            <div class="bar" style="height:50%" data-value="500" data-month="Mar"><div class="bar-tooltip">$500K</div></div>
                            <div class="bar" style="height:70%" data-value="700" data-month="Abr"><div class="bar-tooltip">$700K</div></div>
                            <div class="bar" style="height:65%" data-value="650" data-month="May"><div class="bar-tooltip">$650K</div></div>
                            <div class="bar" style="height:80%" data-value="800" data-month="Jun"><div class="bar-tooltip">$800K</div></div>
                            <div class="bar" style="height:75%" data-value="750" data-month="Jul"><div class="bar-tooltip">$750K</div></div>
                            <div class="bar" style="height:90%" data-value="900" data-month="Ago"><div class="bar-tooltip">$900K</div></div>
                            <div class="bar" style="height:85%" data-value="850" data-month="Sep"><div class="bar-tooltip">$850K</div></div>
                            <div class="bar" style="height:95%" data-value="950" data-month="Oct"><div class="bar-tooltip">$950K</div></div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-footer">
                    <div class="info-item"><i class="fas fa-clock"></i><span>Actualizado en tiempo real</span></div>
                    <div class="info-item"><i class="fas fa-shield-halved"></i><span>100% Seguro</span></div>
                    <div class="info-item"><i class="fas fa-cloud"></i><span>Sistema en la Nube</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features">
    <div class="features-background-slider">
        <div class="bg-slide active" style="background-image: url('https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=1920');"></div>
        <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1518770660439-4636190af475?w=1920');"></div>
        <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1504639725590-34d0984388bd?w=1920');"></div>
        <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1487058792275-0ad4aaf24ca7?w=1920');"></div>
    </div>
    <div class="features-overlay"></div>

    <div class="container">
        <div class="section-header">
            <h2>¿Por qué elegir SauroSoftware?</h2>
            <p>Informatica y Sistemas ofrece diversos servicios para cubrir todas sus necesidades empresariales.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-code"></i></div>
                <h3>Desarrollo Personalizado</h3>
                <p>Creamos software a medida que se adapta perfectamente a tus necesidades empresariales.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h3>Soporte 24/7</h3>
                <p>Equipo técnico disponible en todo momento para resolver cualquier inconveniente.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h3>Seguridad Garantizada</h3>
                <p>Implementamos las mejores prácticas de seguridad en todos nuestros desarrollos.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-rocket"></i></div>
                <h3>Tecnología de Punta</h3>
                <p>Utilizamos las últimas tecnologías y frameworks del mercado.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                <h3>Escalabilidad</h3>
                <p>Soluciones que crecen junto con tu negocio sin limitaciones.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-users-cog"></i></div>
                <h3>Equipo Experto</h3>
                <p>Profesionales certificados con años de experiencia en la industria.</p>
            </div>
        </div>

        <div class="carousel-indicators">
            <span class="indicator active"></span>
            <span class="indicator"></span>
            <span class="indicator"></span>
            <span class="indicator"></span>
        </div>
    </div>
</section>


<!-- Services Preview -->
<section class="services-preview">
    <div class="container">
        <div class="section-header">
            <h2>Nuestros Servicios Principales</h2>
            <p>Soluciones completas para todas tus necesidades tecnológicas</p>
        </div>

        <div class="services-grid">
            <div class="service-card">
                <div class="service-number">01</div>
                <i class="fas fa-laptop-code service-icon"></i>
                <h3>Soporte en Sistemas</h3>
                <p>Mantenimiento, actualización y solución de errores para garantizar el correcto funcionamiento de tus sistemas y aplicaciones.</p>
                <a href="{{ url('/servicios') }}" class="service-link">Ver más <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-number">02</div>
                <i class="fas fa-tools service-icon"></i>
                <h3>Soporte Técnico</h3>
                <p>Mantenimiento preventivo y correctivo de tus sistemas informáticos con respuesta rápida y efectiva.</p>
                <a href="{{ url('/servicios') }}" class="service-link">Ver más <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-number">03</div>
                <i class="fas fa-cloud service-icon"></i>
                <h3>Asesoramiento Técnico</h3>
                <p>Evaluación y recomendación de soluciones tecnológicas para optimizar procesos y mejorar la infraestructura digital.</p>
                <a href="{{ url('/servicios') }}" class="service-link">Ver más <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <div class="service-number">04</div>
                <i class="fas fa-database service-icon"></i>
                <h3>Gestión de Datos</h3>
                <p>Análisis, almacenamiento y optimización de bases de datos para tu empresa.</p>
                <a href="{{ url('/servicios') }}" class="service-link">Ver más <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿Listo para transformar tu negocio?</h2>
            <p>Contáctanos hoy y descubre cómo podemos ayudarte a alcanzar tus objetivos tecnológicos</p>
            <a href="{{ url('/contacto') }}" class="btn btn-primary">Solicitar Cotización</a>
        </div>
    </div>
</section>

@endsection
