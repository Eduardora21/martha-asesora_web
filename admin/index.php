<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

verificarSesion();

// Conteo de fotos adicionales por propiedad + datos principales
$sql = "
    SELECT p.*, COUNT(pi.id) AS total_fotos
    FROM propiedades p
    LEFT JOIN propiedad_imagenes pi ON pi.propiedad_id = p.id
    GROUP BY p.id
    ORDER BY p.destacada DESC, p.creado_en DESC
";
$propiedades = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de gestión | Martha Cecilia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: var(--brand-navy);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Panel de gestión <span class="fw-normal opacity-75 small">· Martha Cecilia</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Ver sitio
                </a>
                <a href="logout.php" class="btn btn-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1" style="color: var(--brand-navy);">Propiedades registradas</h1>
                <p class="small text-muted mb-0">
                    Hola, <strong><?= htmlspecialchars($_SESSION['admin_nombre'] ?? 'Martha') ?></strong>. Administra tus propiedades y su galería de fotos.
                </p>
            </div>
            <a href="crear.php" class="btn btn-brand-whatsapp">
                <i class="bi bi-plus-lg me-1"></i> Nueva propiedad
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr class="small text-muted text-uppercase">
                            <th>Propiedad</th>
                            <th>Tipo / Op.</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th>Galería</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($propiedades as $prop): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <?php if (!empty($prop['imagen_principal']) && file_exists(__DIR__ . '/../' . $prop['imagen_principal'])): ?>
                                            <img src="../<?= htmlspecialchars($prop['imagen_principal']) ?>" alt="" class="rounded border" style="width: 56px; height: 42px; object-fit: cover;">
                                        <?php else: ?>
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center" style="width: 56px; height: 42px;">
                                                <i class="bi bi-house text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="fw-semibold small"><?= htmlspecialchars($prop['titulo']) ?></div>
                                            <div class="text-muted" style="font-size: 0.78rem;">
                                                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($prop['ubicacion']) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">
                                    <span class="tag-type"><?= htmlspecialchars($prop['tipo_propiedad']) ?></span>
                                    <span class="tag-op"><?= htmlspecialchars($prop['operacion']) ?></span>
                                </td>
                                <td class="fw-bold small" style="color: var(--brand-navy);">
                                    <?= htmlspecialchars($prop['moneda']) ?> <?= number_format((float)$prop['precio'], 0) ?>
                                </td>
                                <td>
                                    <span class="badge rounded-pill <?= $prop['estado'] === 'Disponible' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($prop['estado']) ?>
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    <i class="bi bi-images me-1"></i><?= (int)$prop['total_fotos'] ?> extra
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="fotos.php?id=<?= (int)$prop['id'] ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-images me-1"></i> Fotos
                                    </a>
                                    <a href="editar.php?id=<?= (int)$prop['id'] ?>" class="btn btn-outline-secondary btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($propiedades)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    No hay propiedades registradas todavía.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>