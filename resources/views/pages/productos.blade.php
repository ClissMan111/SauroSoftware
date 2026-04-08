@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/productos.css') }}">

<section class="page-header">
    <div class="container">

        <h1>Nuestros Productos</h1>
        <p>Software empresarial listo para usar</p>

        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> /
            <span>Productos</span>
        </div>

    </div>
</section>


<section class="products-grid">
    <div class="container">
        <div class="products-container">

            <!-- Producto 1 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-cash-register"></i>
                    <span class="product-badge">Popular</span>
                </div>

                <div class="product-info">

                    <span class="product-category">POS System</span>
                    <h3>SauroPOS</h3>

                    <p>
                        Sistema de punto de venta completo para tiendas,
                        restaurantes y negocios retail. Gestión de inventario,
                        ventas y reportes en tiempo real.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Gestión de inventario</li>
                        <li><i class="fas fa-check"></i> Múltiples sucursales</li>
                        <li><i class="fas fa-check"></i> Reportes detallados</li>
                        <li><i class="fas fa-check"></i> Integración con hardware</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $499<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>


            <!-- Producto 2 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-building"></i>
                    <span class="product-badge">Nuevo</span>
                </div>

                <div class="product-info">

                    <span class="product-category">ERP System</span>
                    <h3>SauroERP</h3>

                    <p>
                        Sistema de planificación de recursos empresariales modular.
                        Controla finanzas, inventario, RR.HH y operaciones desde
                        una sola plataforma.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Contabilidad integrada</li>
                        <li><i class="fas fa-check"></i> Gestión de RR.HH</li>
                        <li><i class="fas fa-check"></i> Control de proyectos</li>
                        <li><i class="fas fa-check"></i> CRM incluido</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $1,299<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>


            <!-- Producto 3 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-user-friends"></i>
                </div>

                <div class="product-info">

                    <span class="product-category">CRM System</span>
                    <h3>SauroCRM</h3>

                    <p>
                        Gestión de relaciones con clientes.
                        Organiza contactos, oportunidades de venta
                        y automatiza tu proceso comercial.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Gestión de leads</li>
                        <li><i class="fas fa-check"></i> Pipeline de ventas</li>
                        <li><i class="fas fa-check"></i> Email marketing</li>
                        <li><i class="fas fa-check"></i> Automatizaciones</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $399<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>


            <!-- Producto 4 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="product-info">

                    <span class="product-category">Analytics</span>
                    <h3>SauroBI</h3>

                    <p>
                        Plataforma de Business Intelligence.
                        Transforma datos en insights accionables con
                        dashboards interactivos y reportes automatizados.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Dashboards personalizables</li>
                        <li><i class="fas fa-check"></i> Reportes automáticos</li>
                        <li><i class="fas fa-check"></i> Análisis predictivo</li>
                        <li><i class="fas fa-check"></i> Múltiples fuentes de datos</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $799<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>


            <!-- Producto 5 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-shopping-bag"></i>
                </div>

                <div class="product-info">

                    <span class="product-category">E-commerce</span>
                    <h3>SauroShop</h3>

                    <p>
                        Plataforma completa de comercio electrónico.
                        Crea tu tienda online profesional con todas
                        las herramientas necesarias.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Catálogo ilimitado</li>
                        <li><i class="fas fa-check"></i> Pasarelas de pago</li>
                        <li><i class="fas fa-check"></i> Gestión de pedidos</li>
                        <li><i class="fas fa-check"></i> SEO optimizado</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $699<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>


            <!-- Producto 6 -->
            <div class="product-card">

                <div class="product-image">
                    <i class="fas fa-tasks"></i>
                </div>

                <div class="product-info">

                    <span class="product-category">Project Management</span>
                    <h3>SauroProject</h3>

                    <p>
                        Software de gestión de proyectos y colaboración en equipo.
                        Mantén todos tus proyectos organizados y en tiempo.
                    </p>

                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> Tableros Kanban</li>
                        <li><i class="fas fa-check"></i> Diagramas de Gantt</li>
                        <li><i class="fas fa-check"></i> Time tracking</li>
                        <li><i class="fas fa-check"></i> Colaboración en equipo</li>
                    </ul>

                    <div class="product-footer">

                        <div class="product-price">
                            $299<span>/año</span>
                        </div>

                        <a href="{{ url('contacto') }}" class="btn-product">
                            Comprar
                        </a>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="cta-section">

    <div class="container">

        <div class="cta-content">

            <h2>¿Necesitas ayuda para elegir?</h2>

            <p>
                Nuestros expertos te ayudarán
                a encontrar la solución perfecta
            </p>

            <a href="{{ url('contacto') }}" class="btn btn-primary">
                Hablar con un Asesor
            </a>

        </div>

    </div>

</section>

<script src="{{ asset('assets/js/main.js') }}"></script>
<script src="{{ asset('assets/js/forms.js') }}"></script>

@endsection
