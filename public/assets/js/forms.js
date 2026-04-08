/* ============================================================
   SAUROSOFTWARE — forms.js
   Helper global para formularios.
   La lógica de submit está en cada vista con @push('scripts').
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // Estilo visual de error/éxito en campos individuales
    window.SauroForms = {
        setFieldError(name, message) {
            const input = document.querySelector(`[name="${name}"]`);
            if (!input) return;
            input.style.borderColor = message ? '#ef4444' : '';
            const errEl = document.getElementById(`err-${name}`);
            if (errEl) {
                errEl.textContent    = message;
                errEl.style.display  = message ? 'block' : 'none';
            }
        },

        clearErrors(form) {
            form.querySelectorAll('input, textarea, select').forEach(el => {
                el.style.borderColor = '';
            });
            form.querySelectorAll('[id^="err-"]').forEach(el => {
                el.textContent   = '';
                el.style.display = 'none';
            });
        },

        setLoading(btn, loading, originalHTML) {
            btn.disabled = loading;
            btn.innerHTML = loading
                ? '<i class="fas fa-spinner fa-spin"></i> Enviando...'
                : originalHTML;
        },

        showMessage(el, type, text) {
            el.className = `form-message ${type} show`;
            el.innerHTML = `<i class="fas fa-${type === 'success' ? 'check' : 'times'}-circle"></i> ${text}`;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => { el.className = 'form-message'; }, 7000);
        },
    };

    // Eliminar el color de error cuando el usuario empiece a escribir
    document.querySelectorAll('input, textarea, select').forEach(el => {
        el.addEventListener('input', function () {
            this.style.borderColor = '';
            const err = document.getElementById(`err-${this.name}`);
            if (err) { err.textContent = ''; err.style.display = 'none'; }
        });
    });

});
