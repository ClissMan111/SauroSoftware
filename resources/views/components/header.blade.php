<header id="header">
    <nav>
        <!-- Logo -->
        <div class="logo">
            <img src="{{ asset('assets/images/LOGO.png') }}" alt="SauroSoftware Logo">
            <span>SauroSoftware</span>
        </div>

        <!-- Navegación -->
        <ul class="nav-links" id="navLinks">
            <li>
                <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">
                    Inicio
                </a>
            </li>

            <li class="dropdown">
                <a href="#" class="{{ request()->is('quienes-somos') || request()->is('que-hacemos') ? 'active' : '' }}">
                    Nosotros <i class="fas fa-chevron-down"></i>
                </a>
                <div class="dropdown-content">
                    <a href="{{ url('/quienes-somos') }}" class="{{ request()->is('quienes-somos') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Quiénes Somos
                    </a>
                    <a href="{{ url('/que-hacemos') }}" class="{{ request()->is('que-hacemos') ? 'active' : '' }}">
                        <i class="fas fa-briefcase"></i> Qué Hacemos
                    </a>
                </div>
            </li>

            <li>
                <a href="{{ url('/servicios') }}" class="{{ request()->is('servicios') ? 'active' : '' }}">
                    Servicios
                </a>
            </li>

            <li>
                <a href="{{ url('/productos') }}" class="{{ request()->is('productos') ? 'active' : '' }}">
                    Productos
                </a>
            </li>

            <li>
                <a href="{{ url('/soporte') }}" class="{{ request()->is('soporte') ? 'active' : '' }}">
                    Soporte
                </a>
            </li>

            <li>
                <a href="{{ url('/contacto') }}" class="{{ request()->is('contacto') ? 'active' : '' }}">
                    Contacto
                </a>
            </li>

            <li>
                <a href="{{ url('/descargas') }}" class="nav-descargas {{ request()->is('descargas') ? 'active' : '' }}">
                    <i class="fas fa-download"></i> Descargas
                </a>
            </li>

            <li>
                <a href="{{ url('/area-clientes') }}" class="nav-clientes {{ request()->is('area-clientes') ? 'active' : '' }}">
                    <i class="fas fa-user-shield"></i> Área de Clientes
                </a>
            </li>
        </ul>

        <!-- Mobile Menu Toggle -->
        <div class="menu-toggle" id="menuToggle" aria-label="Menú" role="button" tabindex="0">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>
</header>
