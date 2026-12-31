document.addEventListener('DOMContentLoaded', () => {
    // Galería de miniaturas en propiedad.php
    const fotoPrincipal = document.getElementById('fotoPrincipal');
    const thumbButtons = document.querySelectorAll('.gallery-thumb-btn');

    if (fotoPrincipal && thumbButtons.length > 0) {
        thumbButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                fotoPrincipal.src = btn.dataset.src;
                thumbButtons.forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });
    }

    // Botón copiar enlace en propiedad.php
    const btnCopiar = document.getElementById('btnCopiarEnlace');
    if (btnCopiar) {
        btnCopiar.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                const textoOriginal = btnCopiar.innerHTML;
                btnCopiar.innerHTML = '<i class="bi bi-check2 me-1"></i> Enlace copiado';
                btnCopiar.classList.remove('btn-outline-primary');
                btnCopiar.classList.add('btn-success');

                setTimeout(() => {
                    btnCopiar.innerHTML = textoOriginal;
                    btnCopiar.classList.remove('btn-success');
                    btnCopiar.classList.add('btn-outline-primary');
                }, 2000);
            } catch (err) {
                prompt('Copia este enlace:', window.location.href);
            }
        });
    }
});