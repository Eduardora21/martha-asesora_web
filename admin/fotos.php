<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

verificarSesion();

$propiedadId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM propiedades WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $propiedadId]);
$prop = $stmt->fetch();

if (!$prop) {
    header('Location: index.php');
    exit;
}

$mensaje = '';
$error = '';

// Eliminar una foto de la galería
if (isset($_GET['eliminar'])) {
    $fotoId = (int)$_GET['eliminar'];
    $stmtFoto = $pdo->prepare("SELECT * FROM propiedad_imagenes WHERE id = :id AND propiedad_id = :prop_id LIMIT 1");
    $stmtFoto->execute([':id' => $fotoId, ':prop_id' => $propiedadId]);
    $foto = $stmtFoto->fetch();

    if ($foto) {
        $rutaFisica = __DIR__ . '/../' . $foto['ruta_imagen'];
        if (file_exists($rutaFisica)) {
            unlink($rutaFisica);
        }
        $pdo->prepare("DELETE FROM propiedad_imagenes WHERE id = :id")->execute([':id' => $fotoId]);
        $mensaje = 'Foto eliminada correctamente.';
    }
}

// Subir una o varias fotos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['fotos']['name'][0])) {
    $dirDestino = __DIR__ . '/../assets/img/propiedades/';
    if (!is_dir($dirDestino)) {
        mkdir($dirDestino, 0775, true);
    }

    $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
    $subidas = 0;

    foreach ($_FILES['fotos']['tmp_name'] as $i => $tmpName) {
        if ($_FILES['fotos']['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $nombreOriginal = $_FILES['fotos']['name'][$i];
        $ext = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        if (!in_array($ext, $permitidas, true)) {
            continue;
        }

        $nuevoNombre = 'prop_' . $propiedadId . '_' . uniqid() . '.' . $ext;
        $rutaFisica = $dirDestino . $nuevoNombre;
        $rutaRelativa = 'assets/img/propiedades/' . $nuevoNombre;

        if (move_uploaded_file($tmpName, $rutaFisica)) {
            $stmtInsert = $pdo->prepare("
                INSERT INTO propiedad_imagenes (propiedad_id, ruta_imagen, orden)
                VALUES (:prop_id, :ruta, :orden)
            ");
            $stmtInsert->execute([
                ':prop_id' => $propiedadId,
                ':ruta' => $rutaRelativa,
                ':orden' => $i
            ]);
            $subidas++;
        }
    }

    if ($subidas > 0) {
        $mensaje = "Se subieron {$subidas} foto(s) correctamente.";
    } else {
        $error = 'No se pudo subir ningún archivo. Usa imágenes JPG, PNG o WebP.';
    }
}

// Obtener galería actual
$stmtGaleria = $pdo->prepare("SELECT * FROM propiedad_imagenes WHERE propiedad_id = :prop_id ORDER BY orden ASC, id ASC");
$stmtGaleria->execute([':prop_id' => $propiedadId]);
$galeria = $stmtGaleria->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galería de fotos | Panel de gestión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: var(--brand-navy);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Panel de gestión <span class="fw-normal opacity-75 small">· Galería</span>
            </a>
            <div class="d-flex gap-2">
                <a href="index.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Volver
                </a>
                <a href="../propiedad.php?slug=<?= urlencode($prop['slug']) ?>" target="_blank" class="btn btn-light btn-sm">
                    Ver en el sitio
                </a>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div class="mb-4">
            <h1 class="h4 fw-bold mb-1" style="color: var(--brand-navy);"><?= htmlspecialchars($prop['titulo']) ?></h1>
            <p class="small text-muted mb-0">
                <i class="bi bi-geo-alt me-1"></i><?= htmlspecialchars($prop['ubicacion']) ?> · Administra las fotos adicionales que verá el cliente.
            </p>
        </div>

        <?php if ($mensaje !== ''): ?>
            <div class="alert alert-success py-2 small"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
            <h2 class="h6 fw-bold mb-3">Subir nuevas fotos</h2>
            <form method="POST" action="fotos.php?id=<?= $propiedadId ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <input type="file" name="fotos[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple required>
                    <div class="form-text">Puedes seleccionar varias imágenes a la vez (JPG, PNG o WebP).</div>
                </div>
                <button type="submit" class="btn btn-brand-whatsapp">
                    <i class="bi bi-cloud-upload me-1"></i> Subir fotos
                </button>
            </form>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h2 class="h6 fw-bold mb-3">Fotos en la galería (<?= count($galeria) ?>)</h2>
            <?php if (empty($galeria)): ?>
                <p class="text-muted small mb-0">Todavía no has subido fotos adicionales para esta propiedad.</p>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($galeria as $img): ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="border rounded-3 overflow-hidden bg-white h-100 d-flex flex-column">
                                <img src="../<?= htmlspecialchars($img['ruta_imagen']) ?>" alt="" style="width: 100%; height: 150px; object-fit: cover;">
                                <div class="p-2 text-end mt-auto">
                                    <a href="fotos.php?id=<?= $propiedadId ?>&eliminar=<?= (int)$img['id'] ?>"
                                       class="btn btn-outline-danger btn-sm w-100"
                                       onclick="return confirm('¿Seguro que deseas eliminar esta foto?');">
                                        <i class="bi bi-trash me-1"></i> Eliminar
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>