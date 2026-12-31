<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Martha Cecilia | Asesora Inmobiliaria en Ticuantepe y Managua';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="description" content="Asesoría inmobiliaria profesional en Ticuantepe y Managua. Casas, terrenos y propiedades comerciales con respaldo de SOVINIC Bienes Raíces.">

    <!-- Evita parpadeo blanco al recargar en modo oscuro -->
    <script>
        (function () {
            const savedTheme = localStorage.getItem('mc_theme');
            if (savedTheme === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/chat-widget.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg site-navbar sticky-top" id="siteNavbar">
        <div class="container">
            <a class="navbar-brand d-flex flex-column lh-sm" href="index.php">
                <span class="brand-name">Martha Cecilia</span>
                <span class="brand-sub">Asesora Inmobiliaria · SOVINIC</span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button type="button" class="theme-toggle-btn" id="themeToggleMobile" aria-label="Cambiar modo oscuro">
                    <i class="bi bi-moon-stars-fill"></i>
                </button>
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-animated" href="index.php#inicio">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animated" href="index.php#propiedades">Propiedades</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animated" href="index.php#recientes">Recientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-animated" href="index.php#sobre-mi">Sobre mí</a>
                    </li>
                    <li class="nav-item d-none d-lg-block ms-2">
                        <button type="button" class="theme-toggle-btn" id="themeToggle" aria-label="Cambiar modo oscuro" title="Cambiar tema">
                            <i class="bi bi-moon-stars-fill"></i>
                        </button>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-brand-whatsapp btn-sm rounded-pill px-3 py-2 w-100" href="https://wa.link/gsfjvy" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp me-1"></i> Contactar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>