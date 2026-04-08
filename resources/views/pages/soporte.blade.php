@extends('layouts.app')

@section('title', 'Soporte - SauroSoftware')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>Centro de Soporte</h1>
        <p>Estamos aquí para ayudarte 24/7</p>
        <div class="breadcrumb">
            <a href="{{ url('/') }}">Inicio</a> / <span>Soporte</span>
        </div>
    </div>
</section>

<!-- Canales de soporte -->
<section class="support-options">
    <div class="container">
        <div class="section-header">
            <h2>¿Cómo podemos ayudarte?</h2>
            <p>Elige el canal de soporte que mejor se adapte a tus necesidades</p>
        </div>

        <div class="support-grid">
            <div class="support-card">
                <div class="support-icon-large"><i class="fas fa-comments"></i></div>
                <h3>Chat en Vivo</h3>
                <p>Habla con nuestro equipo de soporte en tiempo real. Respuesta inmediata para resolver tus dudas.</p>
                <a href="https://wa.me/59165367798" target="_blank" rel="noopener" class="btn btn-primary">
                    Iniciar Chat
                </a>
            </div>

            <div class="support-card">
                <div class="support-icon-large"><i class="fas fa-envelope"></i></div>
                <h3>Email</h3>
                <p>Envíanos un correo detallado y te responderemos en menos de 24 horas laborables.</p>
                <a href="mailto:soporte@saurosoftware.com" class="btn btn-primary">Enviar Email</a>
            </div>

            <div class="support-card">
                <div class="support-icon-large"><i class="fas fa-phone-alt"></i></div>
                <h3>Teléfono</h3>
                <p>Llámanos directamente para soporte urgente. Disponible 24/7 para clientes premium.</p>
                <a href="tel:+59165367798" class="btn btn-primary">+591 65367798</a>
            </div>

            <div class="support-card">
                <div class="support-icon-large"><i class="fas fa-ticket-alt"></i></div>
                <h3>Ticket de Soporte</h3>
                <p>Crea un ticket y haz seguimiento del progreso de tu solicitud en nuestro sistema.</p>
                <a href="#ticket-form" class="btn btn-primary">Crear Ticket</a>
            </div>
        </div>
    </div>
</section>

<!-- Formulario de Ticket -->
<section class="ticket-section" id="ticket-form">
    <div class="container">
        <div class="section-header">
            <h2>Crear Ticket de Soporte</h2>
            <p>Completa el formulario y nuestro equipo te contactará a la brevedad</p>
        </div>

        <div class="ticket-form-wrapper">
            <div class="form-message" id="ticketMessage"></div>

            <form id="ticketForm" novalidate>
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="t_nombre">Nombre Completo *</label>
                        <input type="text" id="t_nombre" name="nombre" required placeholder="Tu nombre completo">
                        <span class="field-error" id="err-t_nombre"></span>
                    </div>
                    <div class="form-group">
                        <label for="t_empresa">Empresa</label>
                        <input type="text" id="t_empresa" name="empresa" placeholder="Nombre de tu empresa">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="t_email">Email *</label>
                        <input type="email" id="t_email" name="email" required placeholder="tu@empresa.com">
                        <span class="field-error" id="err-t_email"></span>
                    </div>
                    <div class="form-group">
                        <label for="t_canal">Canal *</label>
                        <select id="t_canal" name="canal" required>
                            <option value="ticket" selected>Ticket web</option>
                            <option value="email">Email</option>
                            <option value="telefono">Teléfono</option>
                            <option value="chat">Chat</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="t_asunto">Asunto *</label>
                        <input type="text" id="t_asunto" name="asunto" required placeholder="Describe brevemente el problema">
                        <span class="field-error" id="err-t_asunto"></span>
                    </div>
                    <div class="form-group">
                        <label for="t_prioridad">Prioridad *</label>
                        <select id="t_prioridad" name="prioridad" required>
                            <option value="baja">Baja</option>
                            <option value="media" selected>Media</option>
                            <option value="alta">Alta</option>
                            <option value="critica">Crítica</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="t_descripcion">Descripción detallada *</label>
                    <textarea id="t_descripcion" name="descripcion" required rows="6"
                        placeholder="Describe el problema con detalle: pasos para reproducirlo, mensajes de error, etc."></textarea>
                    <span class="field-error" id="err-t_descripcion"></span>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-ticket-alt"></i> Crear Ticket
                </button>
            </form>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <h2>¿No encontraste lo que buscabas?</h2>
            <p>Contáctanos directamente y te ayudaremos de inmediato</p>
            <a href="{{ url('/contacto') }}" class="btn btn-primary">Contactar Soporte</a>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    const form      = document.getElementById('ticketForm');
    const msgBox    = document.getElementById('ticketMessage');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function showErr(id, msg) {
        const el = document.getElementById('err-' + id);
        if (el) { el.textContent = msg; el.style.display = msg ? 'block' : 'none'; }
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        msgBox.className = 'form-message';

        const btn = form.querySelector('.btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';

        ['t_nombre','t_email','t_asunto','t_descripcion'].forEach(f => showErr(f, ''));

        const body = {
            nombre:      form.nombre.value.trim(),
            empresa:     form.empresa.value.trim(),
            email:       form.email.value.trim(),
            asunto:      form.asunto.value.trim(),
            descripcion: form.descripcion.value.trim(),
            prioridad:   form.prioridad.value,
            canal:       form.canal.value,
        };

        try {
            const res  = await fetch('{{ route("soporte.ticket") }}', {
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
                const errors = data.errors || {};
                const map = { nombre:'t_nombre', email:'t_email', asunto:'t_asunto', descripcion:'t_descripcion' };
                Object.keys(errors).forEach(f => showErr(map[f] || f, errors[f][0]));
                msgBox.className = 'form-message error show';
                msgBox.innerHTML = '<i class="fas fa-exclamation-circle"></i> Por favor corrige los errores.';
            } else if (data.success) {
                msgBox.className = 'form-message success show';
                msgBox.innerHTML = `<i class="fas fa-check-circle"></i> ${data.message}`;
                form.reset();
                msgBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } catch {
            msgBox.className = 'form-message error show';
            msgBox.innerHTML = '<i class="fas fa-times-circle"></i> Error al enviar. Intenta de nuevo.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-ticket-alt"></i> Crear Ticket';
            setTimeout(() => { msgBox.className = 'form-message'; }, 7000);
        }
    });
})();
</script>
@endpush
