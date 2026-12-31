<?php
$pageTitle = $pageTitle ?? 'Martha Cecilia | Asesora Inmobiliaria en Nicaragua';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex flex-column lh-1" href="index.php">
                <span class="brand-name">Martha Cecilia</span>
                <span class="brand-sub">Asesora Inmobiliaria · SOVINIC</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link" href="index.php#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#propiedades">Propiedades</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#sobre-mi">Sobre mí</a></li>
                    <li class="nav-item">
                        <a class="btn btn-brand-whatsapp px-3" href="https://wa.link/gsfjvy" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp me-1"></i> Contactar
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>