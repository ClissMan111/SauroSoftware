<footer>
    <div class="container">
        <div class="footer-content">

            <div class="footer-section">
                <h3>SauroSoftware</h3>
                <p>Transformando ideas en soluciones digitales innovadoras desde 2014.</p>
                <div class="social-links">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>

            <div class="footer-section">
                <h4>Enlaces Rápidos</h4>
                <ul>
                    <li><a href="{{ url('/servicios') }}">Servicios</a></li>
                    <li><a href="{{ url('/productos') }}">Productos</a></li>
                    <li><a href="{{ url('/descargas') }}">Descargas</a></li>
                    <li><a href="{{ url('/soporte') }}">Soporte</a></li>
                    <li><a href="{{ url('/quienes-somos') }}">Quiénes Somos</a></li>
                    <li><a href="{{ url('/contacto') }}">Contacto</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Contacto</h4>
                <ul>
                    <li>
                        <i class="fas fa-phone"></i>
                        <a href="tel:+59165367798">+591 65367798</a>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:info@saurosoftware.com">info@saurosoftware.com</a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        Esteban Arce, Cochabamba, Bolivia
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        Lun–Vie: 08:30 – 18:30
                    </li>
                </ul>
            </div>

            <div class="footer-section">
                <h4>Newsletter</h4>
                <p>Recibe noticias y actualizaciones de nuestros productos.</p>

                <form id="newsletterForm" class="newsletter-form" novalidate>
                    @csrf
                    <input type="email"
                           name="email"
                           placeholder="tu@email.com"
                           required
                           aria-label="Email para newsletter">
                    <button type="submit" aria-label="Suscribirse">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </form>
                <p class="newsletter-msg" id="newsletterMsg" style="display:none;margin-top:.6rem;font-size:.85rem;"></p>

                <div style="margin-top:1.5rem;">
                    <a href="https://wa.me/59165367798"
                       class="whatsapp-btn"
                       target="_blank"
                       rel="noopener">
                        <i class="fab fa-whatsapp"></i> Chatear ahora
                    </a>
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} SauroSoftware. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<script>
(function () {
    const form = document.getElementById('newsletterForm');
    const msg  = document.getElementById('newsletterMsg');
    if (!form) return;

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn   = form.querySelector('button');
        const email = form.querySelector('input[name="email"]').value.trim();
        if (!email) return;

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        try {
            const res  = await fetch('{{ route("newsletter.subscribe") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ email }),
            });
            const data = await res.json();
            msg.style.display = 'block';
            msg.style.color   = data.success ? '#10b981' : '#f59e0b';
            msg.textContent   = data.message;
            if (data.success) form.reset();
        } catch {
            msg.style.display = 'block';
            msg.style.color   = '#ef4444';
            msg.textContent   = 'Error al suscribirse. Intenta de nuevo.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i>';
        }
    });
})();
</script>
