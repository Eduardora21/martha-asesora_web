document.addEventListener('DOMContentLoaded', () => {
    // 0. Modo oscuro / claro + efecto scroll en el navbar
    const root = document.documentElement;
    const toggleBtns = document.querySelectorAll('#themeToggle, #themeToggleMobile');
    const navbar = document.getElementById('siteNavbar');

    const actualizarIconosTema = () => {
        const esOscuro = root.getAttribute('data-theme') === 'dark';
        toggleBtns.forEach((btn) => {
            btn.innerHTML = esOscuro
                ? '<i class="bi bi-sun-fill"></i>'
                : '<i class="bi bi-moon-stars-fill"></i>';
        });
    };

    actualizarIconosTema();

    toggleBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const esOscuro = root.getAttribute('data-theme') === 'dark';
            if (esOscuro) {
                root.removeAttribute('data-theme');
                localStorage.setItem('mc_theme', 'light');
            } else {
                root.setAttribute('data-theme', 'dark');
                localStorage.setItem('mc_theme', 'dark');
            }
            actualizarIconosTema();
        });
    });

    if (navbar) {
        const onScroll = () => {
            navbar.classList.toggle('navbar-scrolled', window.scrollY > 20);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // 1. Galería de miniaturas en propiedad.php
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

    // 2. Botón copiar enlace en propiedad.php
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

    // 3. Carrusel horizontal con flechas + movimiento automático
    const track = document.getElementById('propertiesCarousel');
    const btnPrev = document.getElementById('carouselPrev');
    const btnNext = document.getElementById('carouselNext');

    if (track) {
        const paso = () => {
            const firstCard = track.querySelector('.properties-carousel-item');
            return firstCard ? firstCard.offsetWidth + 20 : 340;
        };

        const avanzar = () => {
            const maxScroll = track.scrollWidth - track.clientWidth;
            if (maxScroll <= 5) return;

            if (track.scrollLeft >= maxScroll - 5) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: paso(), behavior: 'smooth' });
            }
        };

        const retroceder = () => {
            if (track.scrollLeft <= 5) {
                track.scrollTo({ left: track.scrollWidth, behavior: 'smooth' });
            } else {
                track.scrollBy({ left: -paso(), behavior: 'smooth' });
            }
        };

        if (btnNext) btnNext.addEventListener('click', avanzar);
        if (btnPrev) btnPrev.addEventListener('click', retroceder);

        let autoPlay = setInterval(avanzar, 3500);

        const pausar = () => clearInterval(autoPlay);
        const reanudar = () => {
            clearInterval(autoPlay);
            autoPlay = setInterval(avanzar, 3500);
        };

        track.addEventListener('mouseenter', pausar);
        track.addEventListener('mouseleave', reanudar);
        track.addEventListener('touchstart', pausar, { passive: true });
        track.addEventListener('touchend', reanudar, { passive: true });
    }

    // 4. Formulario rápido del footer → Abre Gmail con asunto y mensaje
    const footerForm = document.getElementById('footerGmailForm');
    if (footerForm) {
        footerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const destino = footerForm.dataset.destino || 'martha@marthacecilia.com';
            const asunto = document.getElementById('footerCorreoAsunto').value.trim();
            const mensaje = document.getElementById('footerCorreoMensaje').value.trim();

            if (!asunto || !mensaje) return;

            const gmailUrl = `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(destino)}&su=${encodeURIComponent(asunto)}&body=${encodeURIComponent(mensaje)}`;
            window.open(gmailUrl, '_blank', 'noopener');
        });
    }
});