/* ============================================================
   SAUROSOFTWARE — admin.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── Sidebar toggle (móvil) ────────────────────────────────
    const sidebar  = document.getElementById('sidebar');
    const overlay  = document.getElementById('sidebarOverlay');
    const toggle   = document.getElementById('sidebarToggle');
    const mainArea = document.getElementById('adminMain');

    function openSidebar() {
        sidebar?.classList.add('open');
        overlay?.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('active');
        document.body.style.overflow = '';
    }

    toggle?.addEventListener('click', () => {
        sidebar?.classList.contains('open') ? closeSidebar() : openSidebar();
    });
    overlay?.addEventListener('click', closeSidebar);

    // Cerrar sidebar al navegar (móvil)
    document.querySelectorAll('.nav-item').forEach(item => {
        item.addEventListener('click', () => {
            if (window.innerWidth <= 900) closeSidebar();
        });
    });

    // ── Reloj en topbar ───────────────────────────────────────
    const timeEl = document.getElementById('topbarTime');
    if (timeEl) {
        function updateTime() {
            const now = new Date();
            timeEl.textContent = now.toLocaleTimeString('es-BO', {
                hour: '2-digit', minute: '2-digit'
            });
        }
        updateTime();
        setInterval(updateTime, 30000);
    }

    // ── Auto-dismiss de alertas ───────────────────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s ease, transform .5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ── Preview del icono (formulario descargas) ──────────────
    const iconInput   = document.getElementById('icono');
    const iconPreview = document.getElementById('iconPreview');

    if (iconInput && iconPreview) {
        function updateIconPreview(val) {
            const previewEl = iconPreview.querySelector('i');
            if (previewEl) {
                previewEl.className = val || 'fas fa-file';
            }
        }
        iconInput.addEventListener('input', () => updateIconPreview(iconInput.value.trim()));
        updateIconPreview(iconInput.value.trim());
    }

    // ── Confirmación antes de eliminar ────────────────────────
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // ── Toggle activo en formulario descargas ─────────────────
    const activoCheck = document.getElementById('activo');
    if (activoCheck) {
        activoCheck.addEventListener('change', function () {
            const label = document.getElementById('activoLabel');
            if (label) label.textContent = this.checked ? 'Activo' : 'Inactivo';
        });
    }

    // ── Resaltar fila activa en tablas al hacer clic ──────────
    document.querySelectorAll('.admin-table tbody tr').forEach(row => {
        row.style.cursor = 'pointer';
        row.addEventListener('click', function (e) {
            if (e.target.closest('.table-actions, form, button, a')) return;
            const link = this.querySelector('a');
            if (link) link.click();
        });
    });

    // ── Búsqueda con Enter (evitar doble submit) ──────────────
    document.querySelectorAll('.filter-form input').forEach(input => {
        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form').submit();
            }
        });
    });

});
