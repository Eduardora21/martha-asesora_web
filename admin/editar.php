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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $tipo_propiedad = $_POST['tipo_propiedad'] ?? 'Casa';
    $operacion = $_POST['operacion'] ?? 'Venta';
    $ubicacion = trim($_POST['ubicacion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $moneda = trim($_POST['moneda'] ?? 'US$');
    $area_construccion = trim($_POST['area_construccion'] ?? '') ?: null;
    $area_terreno = trim($_POST['area_terreno'] ?? '') ?: null;
    $habitaciones = $_POST['habitaciones'] !== '' ? (int)$_POST['habitaciones'] : null;
    $banos = $_POST['banos'] !== '' ? (int)$_POST['banos'] : null;
    $resumen = trim($_POST['resumen'] ?? '') ?: null;
    $descripcion = trim($_POST['descripcion'] ?? '');
    $notas_importantes = trim($_POST['notas_importantes'] ?? '') ?: null;
    $forma_pago = trim($_POST['forma_pago'] ?? '') ?: 'Consultar opciones de pago.';
    $estado = $_POST['estado'] ?? 'Disponible';
    $destacada = isset($_POST['destacada']) ? 1 : 0;
    $imagenPrincipal = $prop['imagen_principal'];

    if ($titulo === '' || $ubicacion === '' || $precio <= 0 || $descripcion === '') {
        $error = 'Por favor completa los campos obligatorios: título, ubicación, precio y descripción.';
    } else {
        // Reemplazar foto de portada solo si se sube una nueva
        if (!empty($_FILES['imagen_principal']['name']) && $_FILES['imagen_principal']['error'] === UPLOAD_ERR_OK) {
            $dirDestino = __DIR__ . '/../assets/img/propiedades/';
            if (!is_dir($dirDestino)) {
                mkdir($dirDestino, 0775, true);
            }

            $ext = strtolower(pathinfo($_FILES['imagen_principal']['name'], PATHINFO_EXTENSION));
            $permitidas = ['jpg', 'jpeg', 'png', 'webp'];

            if (in_array($ext, $permitidas, true)) {
                $nuevoNombre = 'portada_' . uniqid() . '.' . $ext;
                if (move_uploaded_file($_FILES['imagen_principal']['tmp_name'], $dirDestino . $nuevoNombre)) {
                    $imagenPrincipal = 'assets/img/propiedades/' . $nuevoNombre;
                }
            } else {
                $error = 'La imagen de portada debe ser JPG, PNG o WebP.';
            }
        }

        if ($error === '') {
            $stmtUpd = $pdo->prepare("
                UPDATE propiedades SET
                    titulo = :titulo,
                    tipo_propiedad = :tipo_propiedad,
                    operacion = :operacion,
                    ubicacion = :ubicacion,
                    precio = :precio,
                    moneda = :moneda,
                    area_construccion = :area_construccion,
                    area_terreno = :area_terreno,
                    habitaciones = :habitaciones,
                    banos = :banos,
                    resumen = :resumen,
                    descripcion = :descripcion,
                    notas_importantes = :notas_importantes,
                    forma_pago = :forma_pago,
                    imagen_principal = :imagen_principal,
                    estado = :estado,
                    destacada = :destacada
                WHERE id = :id
            ");

            $stmtUpd->execute([
                ':titulo' => $titulo,
                ':tipo_propiedad' => $tipo_propiedad,
                ':operacion' => $operacion,
                ':ubicacion' => $ubicacion,
                ':precio' => $precio,
                ':moneda' => $moneda,
                ':area_construccion' => $area_construccion,
                ':area_terreno' => $area_terreno,
                ':habitaciones' => $habitaciones,
                ':banos' => $banos,
                ':resumen' => $resumen,
                ':descripcion' => $descripcion,
                ':notas_importantes' => $notas_importantes,
                ':forma_pago' => $forma_pago,
                ':imagen_principal' => $imagenPrincipal,
                ':estado' => $estado,
                ':destacada' => $destacada,
                ':id' => $propiedadId
            ]);

            // Recargar datos actualizados
            $stmt->execute([':id' => $propiedadId]);
            $prop = $stmt->fetch();
            $mensaje = 'Propiedad actualizada correctamente.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar propiedad | Panel de gestión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: var(--brand-navy);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Panel de gestión <span class="fw-normal opacity-75 small">· Editar</span>
            </a>
            <div class="d-flex gap-2">
                <a href="fotos.php?id=<?= $propiedadId ?>" class="btn btn-light btn-sm">
                    <i class="bi bi-images me-1"></i> Galería
                </a>
                <a href="index.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Volver
                </a>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h1 class="h4 fw-bold mb-1" style="color: var(--brand-navy);">Editar propiedad</h1>
                    <p class="small text-muted mb-4">Modifica los datos o reemplaza la foto de portada.</p>

                    <?php if ($mensaje !== ''): ?>
                        <div class="alert alert-success py-2 small"><?= htmlspecialchars($mensaje) ?></div>
                    <?php endif; ?>
                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="editar.php?id=<?= $propiedadId ?>" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Título *</label>
                                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($prop['titulo']) ?>" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Tipo de propiedad</label>
                                <select name="tipo_propiedad" class="form-select">
                                    <?php foreach (['Casa', 'Terreno', 'Comercial'] as $op): ?>
                                        <option value="<?= $op ?>" <?= $prop['tipo_propiedad'] === $op ? 'selected' : '' ?>><?= $op ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Operación</label>
                                <select name="operacion" class="form-select">
                                    <?php foreach (['Venta', 'Alquiler'] as $op): ?>
                                        <option value="<?= $op ?>" <?= $prop['operacion'] === $op ? 'selected' : '' ?>><?= $op ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Estado</label>
                                <select name="estado" class="form-select">
                                    <?php foreach (['Disponible', 'Vendida', 'Alquilada', 'Pausada'] as $op): ?>
                                        <option value="<?= $op ?>" <?= $prop['estado'] === $op ? 'selected' : '' ?>><?= $op ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Ubicación *</label>
                                <input type="text" name="ubicacion" class="form-control" value="<?= htmlspecialchars($prop['ubicacion']) ?>" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Moneda</label>
                                <select name="moneda" class="form-select">
                                    <option value="US$" <?= $prop['moneda'] === 'US$' ? 'selected' : '' ?>>US$</option>
                                    <option value="C$" <?= $prop['moneda'] === 'C$' ? 'selected' : '' ?>>C$</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Precio *</label>
                                <input type="number" step="0.01" min="0" name="precio" class="form-control" value="<?= htmlspecialchars($prop['precio']) ?>" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Área construcción</label>
                                <input type="text" name="area_construccion" class="form-control" value="<?= htmlspecialchars($prop['area_construccion'] ?? '') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Área terreno</label>
                                <input type="text" name="area_terreno" class="form-control" value="<?= htmlspecialchars($prop['area_terreno'] ?? '') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Habitaciones</label>
                                <input type="number" min="0" name="habitaciones" class="form-control" value="<?= htmlspecialchars($prop['habitaciones'] ?? '') ?>">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Baños</label>
                                <input type="number" min="0" name="banos" class="form-control" value="<?= htmlspecialchars($prop['banos'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Resumen corto</label>
                                <input type="text" name="resumen" class="form-control" value="<?= htmlspecialchars($prop['resumen'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Descripción completa *</label>
                                <textarea name="descripcion" rows="4" class="form-control" required><?= htmlspecialchars($prop['descripcion']) ?></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Notas importantes (opcional)</label>
                                <input type="text" name="notas_importantes" class="form-control" value="<?= htmlspecialchars($prop['notas_importantes'] ?? '') ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Forma de pago</label>
                                <input type="text" name="forma_pago" class="form-control" value="<?= htmlspecialchars($prop['forma_pago'] ?? '') ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold">Foto de portada actual</label>
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <?php if (!empty($prop['imagen_principal']) && file_exists(__DIR__ . '/../' . $prop['imagen_principal'])): ?>
                                        <img src="../<?= htmlspecialchars($prop['imagen_principal']) ?>" alt="" class="rounded border" style="width: 90px; height: 68px; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted small">Sin imagen cargada</span>
                                    <?php endif; ?>
                                    <input type="file" name="imagen_principal" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                </div>
                                <div class="form-text">Deja vacío si no quieres cambiar la portada actual.</div>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="destacada" id="destacada" value="1" <?= !empty($prop['destacada']) ? 'checked' : '' ?>>
                                    <label class="form-check-label small" for="destacada">Marcar como propiedad destacada</label>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-brand-primary px-4">
                                    <i class="bi bi-save me-1"></i> Guardar cambios
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>