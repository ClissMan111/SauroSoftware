@extends('layouts.app')

@section('title', 'Contacto - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Contáctanos</h1>
        <p>Estamos aquí para ayudarte con tu proyecto</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Contacto</span>
        </div>
    </div>
</section>

<section class="contact-info-section">
    <div class="container">
        <div class="contact-container">

            <!-- Info -->
            <div class="contact-info">
                <h2>Información de Contacto</h2>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="info-content">
                        <h4>Dirección</h4>
                        <p>Esteban Arce, Edificio Piso 3<br>Cochabamba, Bolivia</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="info-content">
                        <h4>Teléfono</h4>
                        <p>
                            <a href="tel:+59165367798">+591 65367798</a><br>
                            <a href="https://wa.me/59165367798" target="_blank" rel="noopener">+591 65367798 (WhatsApp)</a>
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div class="info-content">
                        <h4>Email</h4>
                        <p>
                            <a href="mailto:info@saurosoftware.com">info@saurosoftware.com</a><br>
                            <a href="mailto:ventas@saurosoftware.com">ventas@saurosoftware.com</a><br>
                            <a href="mailto:soporte@saurosoftware.com">soporte@saurosoftware.com</a>
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div class="info-content">
                        <h4>Horario de Atención</h4>
                        <p>
                            Lunes a Viernes: 08:30 – 12:30 / 14:30 – 18:30<br>
                            Sábados: 08:30 – 12:30<br>
                            Domingos: Cerrado<br>
                            <span style="color:var(--accent-color);">Soporte 24/7 disponible</span>
                        </p>
                    </div>
                </div>

                <div class="social-links-large">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://wa.me/59165367798" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Formulario -->
            <div class="contact-form-container">
                <h2>Envíanos un Mensaje</h2>

                <div class="form-message" id="formMessage"></div>

                <form id="contactForm" novalidate>
                    @csrf
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre Completo *</label>
                            <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre completo">
                            <span class="field-error" id="err-nombre"></span>
                        </div>
                        <div class="form-group">
                            <label for="empresa">Empresa</label>
                            <input type="text" id="empresa" name="empresa" placeholder="Nombre de tu empresa">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="tu@email.com">
                            <span class="field-error" id="err-email"></span>
                        </div>
                        <div class="form-group">
                            <label for="telefono">Teléfono *</label>
                            <input type="tel" id="telefono" name="telefono" required placeholder="+591 12345678">
                            <span class="field-error" id="err-telefono"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="asunto">Asunto *</label>
                        <select id="asunto" name="asunto" required>
                            <option value="">Selecciona un asunto</option>
                            <option value="cotizacion">Solicitud de Cotización</option>
                            <option value="soporte">Soporte Técnico</option>
                            <option value="ventas">Información de Ventas</option>
                            <option value="desarrollo">Desarrollo Personalizado</option>
                            <option value="consultoria">Consultoría</option>
                            <option value="otro">Otro</option>
                        </select>
                        <span class="field-error" id="err-asunto"></span>
                    </div>

                    <div class="form-group">
                        <label for="presupuesto">Presupuesto Estimado</label>
                        <select id="presupuesto" name="presupuesto">
                            <option value="">Selecciona un rango</option>
                            <option value="1000-5000">$1,000 – $5,000</option>
                            <option value="5000-10000">$5,000 – $10,000</option>
                            <option value="10000-25000">$10,000 – $25,000</option>
                            <option value="25000+">Más de $25,000</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required placeholder="Cuéntanos sobre tu proyecto o necesidad..."></textarea>
                        <span class="field-error" id="err-mensaje"></span>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Enviar Mensaje
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

<!-- Mapa -->
<section class="map-section">
    <div class="container">
        <div class="section-header">
            <h2>Encuéntranos</h2>
            <p>Visítanos en nuestra oficina en Cochabamba</p>
        </div>
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1043.4590875347187!2d-66.15618766856319!3d-17.396683826581494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e3738fcf947a7f%3A0x6ebb2e6394bea3ce!2sSAURO%20SOFTWARE!5e1!3m2!1ses-419!2sbo!4v1766796446447!5m2!1ses-419!2sbo"
                allowfullscreen
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Ubicación SauroSoftware">
            </iframe>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    const form    = document.getElementById('contactForm');
    const msgBox  = document.getElementById('formMessage');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function showFieldError(id, msg) {
        const el = document.getElementById('err-' + id);
        if (el) { el.textContent = msg; el.style.display = msg ? 'block' : 'none'; }
        const input = document.getElementById(id);
        if (input) input.style.borderColor = msg ? '#ef4444' : '';
    }

    function clearErrors() {
        ['nombre','email','telefono','asunto','mensaje'].forEach(f => showFieldError(f, ''));
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        clearErrors();
        msgBox.className = 'form-message';
        msgBox.textContent = '';

        const btn = form.querySelector('.btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';

        const body = {
            nombre:      form.nombre.value.trim(),
            empresa:     form.empresa.value.trim(),
            email:       form.email.value.trim(),
            telefono:    form.telefono.value.trim(),
            asunto:      form.asunto.value,
            presupuesto: form.presupuesto.value,
            mensaje:     form.mensaje.value.trim(),
        };

        try {
            const res  = await fetch('{{ route("contacto.store") }}', {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept':       'application/json',
                },
                body: JSON.stringify(body),
            });

            const data = await res.json();

            if (res.status === 422) {
                // Errores de validación de Laravel
                const errors = data.errors || {};
                Object.keys(errors).forEach(field => {
                    showFieldError(field, errors[field][0]);
                });
                msgBox.className = 'form-message error show';
                msgBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> Por favor corrige los errores indicados.';
            } else if (data.success) {
                msgBox.className = 'form-message success show';
                msgBox.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                form.reset();
                // Scroll al mensaje
                msgBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            } else {
                throw new Error(data.message || 'Error desconocido');
            }
        } catch (err) {
            msgBox.className = 'form-message error show';
            msgBox.innerHTML = '<i class="fas fa-times-circle"></i> ' + (err.message || 'Error al enviar. Intenta de nuevo.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Enviar Mensaje';
            setTimeout(() => { msgBox.className = 'form-message'; }, 6000);
        }
    });

    // Limpiar error al escribir
    form.querySelectorAll('input, textarea, select').forEach(el => {
        el.addEventListener('input', () => showFieldError(el.name, ''));
    });
})();
</script>
@endpush

