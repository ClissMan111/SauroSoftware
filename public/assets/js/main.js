/* ============================================================
   SAUROSOFTWARE — main.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── Header scroll effect ──────────────────────────────────
    const header = document.getElementById('header');
    if (header) {
        const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 50);
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    // ── Mobile menu toggle ────────────────────────────────────
    const toggle   = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            toggle.classList.toggle('active');
            document.body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : '';
        });

        // Cerrar al hacer click en un link
        navLinks.querySelectorAll('a:not(.dropdown > a)').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            });
        });

        // Cerrar al hacer click fuera del menú
        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !toggle.contains(e.target)) {
                navLinks.classList.remove('active');
                toggle.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // ── Dropdown menu (click-based) ───────────────────────────
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        const trigger = dropdown.querySelector('a');
        trigger?.addEventListener('click', (e) => {
            if (window.innerWidth > 768) {
                e.preventDefault();
                dropdown.classList.toggle('open');
            }
        });
    });

    // Cerrar dropdown al hacer click fuera
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
        }
    });

    // ── Carrusel de fondos (Features section) ────────────────
    const slides     = document.querySelectorAll('.bg-slide');
    const indicators = document.querySelectorAll('.indicator');

    if (slides.length > 0) {
        let currentSlide = 0;

        function goToSlide(idx) {
            slides[currentSlide].classList.remove('active');
            indicators[currentSlide]?.classList.remove('active');
            currentSlide = idx % slides.length;
            slides[currentSlide].classList.add('active');
            indicators[currentSlide]?.classList.add('active');
        }

        // Auto-avance cada 5 segundos
        const carouselInterval = setInterval(() => goToSlide(currentSlide + 1), 5000);

        // Click en indicadores
        indicators.forEach((indicator, idx) => {
            indicator.addEventListener('click', () => {
                clearInterval(carouselInterval);
                goToSlide(idx);
            });
        });
    }

    // ── Counter animation ─────────────────────────────────────
    function animateCounter(el) {
        const target   = parseInt(el.dataset.target || el.textContent, 10);
        if (isNaN(target)) return;
        const duration = 1800;
        const step     = target / (duration / 16);
        let current    = 0;

        const timer = setInterval(() => {
            current += step;
            if (current >= target) {
                el.textContent = target;
                clearInterval(timer);
            } else {
                el.textContent = Math.floor(current);
            }
        }, 16);
    }

    // Observar elementos con data-target (stats)
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-target]').forEach(el => counterObserver.observe(el));

    // ── Stat counters en la sección .stats ───────────────────
    const statNumbers = document.querySelectorAll('.stat-number[data-target]');
    statNumbers.forEach(el => counterObserver.observe(el));

    // ── Barra del dashboard (animación de valores) ────────────
    const statValues = document.querySelectorAll('.stat-value[data-target]');
    const dashboardObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                dashboardObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    statValues.forEach(el => dashboardObserver.observe(el));

    // ── Smooth scroll para anclas internas ────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ── Animación de entrada con IntersectionObserver ─────────
    const fadeObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity    = '1';
                entry.target.style.transform  = 'translateY(0)';
                fadeObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.service-card, .service-item, .mv-card, .cert-card, .team-member, .industry-card, .download-card, .support-card, .timeline-item').forEach(el => {
        el.style.opacity   = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity .6s ease, transform .6s ease';
        fadeObserver.observe(el);
    });

    // ── Active nav link por URL actual ────────────────────────
    const currentPath = window.location.pathname;
    document.querySelectorAll('.nav-links a').forEach(link => {
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }
    });

});
