<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/auth.php';

verificarSesion();

function generarSlug(string $texto): string
{
    $texto = mb_strtolower(trim($texto), 'UTF-8');
    $reemplazos = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u',
        'ñ' => 'n', 'ü' => 'u'
    ];
    $texto = strtr($texto, $reemplazos);
    $texto = preg_replace('/[^a-z0-9]+/', '-', $texto);
    return trim($texto, '-') ?: 'propiedad-' . time();
}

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
    $habitaciones = ($_POST['habitaciones'] ?? '') !== '' ? (int)$_POST['habitaciones'] : null;
    $banos = ($_POST['banos'] ?? '') !== '' ? (int)$_POST['banos'] : null;
    $resumen = trim($_POST['resumen'] ?? '') ?: null;
    $descripcion = trim($_POST['descripcion'] ?? '');
    $notas_importantes = trim($_POST['notas_importantes'] ?? '') ?: null;
    $forma_pago = trim($_POST['forma_pago'] ?? '') ?: 'Consultar opciones de pago.';
    $estado = $_POST['estado'] ?? 'Disponible';
    $destacada = isset($_POST['destacada']) ? 1 : 0;

    if ($titulo === '' || $ubicacion === '' || $precio <= 0 || $descripcion === '') {
        $error = 'Por favor completa los campos obligatorios: título, ubicación, precio y descripción.';
    } else {
        // Generar slug único
        $slugBase = generarSlug($titulo);
        $slug = $slugBase;
        $contador = 1;
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM propiedades WHERE slug = :slug");
        while (true) {
            $stmtCheck->execute([':slug' => $slug]);
            if ((int)$stmtCheck->fetchColumn() === 0) {
                break;
            }
            $slug = $slugBase . '-' . $contador++;
        }

        // Subir foto de portada (opcional)
        $imagenPrincipal = 'assets/img/placeholder.jpg';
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
            $stmt = $pdo->prepare("
                INSERT INTO propiedades (
                    titulo, slug, tipo_propiedad, operacion, ubicacion, precio, moneda,
                    area_construccion, area_terreno, habitaciones, banos,
                    resumen, descripcion, notas_importantes, forma_pago,
                    imagen_principal, estado, destacada
                ) VALUES (
                    :titulo, :slug, :tipo_propiedad, :operacion, :ubicacion, :precio, :moneda,
                    :area_construccion, :area_terreno, :habitaciones, :banos,
                    :resumen, :descripcion, :notas_importantes, :forma_pago,
                    :imagen_principal, :estado, :destacada
                )
            ");

            $stmt->execute([
                ':titulo' => $titulo,
                ':slug' => $slug,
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
                ':destacada' => $destacada
            ]);

            $nuevoId = (int)$pdo->lastInsertId();
            header("Location: fotos.php?id={$nuevoId}");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva propiedad | Panel de gestión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: var(--brand-navy);">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                Panel de gestión <span class="fw-normal opacity-75 small">· Nueva propiedad</span>
            </a>
            <a href="index.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </nav>

    <main class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h1 class="h4 fw-bold mb-1" style="color: var(--brand-navy);">Registrar nueva propiedad</h1>
                    <p class="small text-muted mb-4">Al guardar, pasarás directo a la galería para subir más fotos si lo necesitas.</p>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="crear.php" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold" for="imagen_principal">Foto de portada (opcional)</label>
                                <input type="file" name="imagen_principal" id="imagen_principal" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAnalizarIA">
                                        <i class="bi bi-stars me-1"></i> Autocompletar con IA
                                    </button>
                                    <span class="small text-muted" id="estadoIA"></span>
                                </div>
                                <div class="form-text">Sube una imagen promocional y pulsa el botón para llenar los datos automáticamente.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" for="titulo">Título *</label>
                                <input type="text" name="titulo" id="titulo" class="form-control" placeholder="Ej. Casa en Villa San Jacinto con terreno adicional" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold" for="tipo_propiedad">Tipo de propiedad</label>
                                <select name="tipo_propiedad" id="tipo_propiedad" class="form-select">
                                    <option value="Casa">Casa</option>
                                    <option value="Terreno">Terreno</option>
                                    <option value="Comercial">Comercial</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold" for="operacion">Operación</label>
                                <select name="operacion" id="operacion" class="form-select">
                                    <option value="Venta">Venta</option>
                                    <option value="Alquiler">Alquiler</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold" for="estado">Estado</label>
                                <select name="estado" id="estado" class="form-select">
                                    <option value="Disponible">Disponible</option>
                                    <option value="Vendida">Vendida</option>
                                    <option value="Alquilada">Alquilada</option>
                                    <option value="Pausada">Pausada</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" for="ubicacion">Ubicación *</label>
                                <input type="text" name="ubicacion" id="ubicacion" class="form-control" placeholder="Ej. Ticuantepe, sobre la pista" required>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label small fw-semibold" for="moneda">Moneda</label>
                                <select name="moneda" id="moneda" class="form-select">
                                    <option value="US$">US$</option>
                                    <option value="C$">C$</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label small fw-semibold" for="precio">Precio *</label>
                                <input type="number" step="0.01" min="0" name="precio" id="precio" class="form-control" placeholder="55000" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold" for="area_construccion">Área construcción</label>
                                <input type="text" name="area_construccion" id="area_construccion" class="form-control" placeholder="Ej. 108 m²">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold" for="area_terreno">Área terreno</label>
                                <input type="text" name="area_terreno" id="area_terreno" class="form-control" placeholder="Ej. 150 vrs²">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold" for="habitaciones">Habitaciones</label>
                                <input type="number" min="0" name="habitaciones" id="habitaciones" class="form-control" placeholder="Ej. 3">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label small fw-semibold" for="banos">Baños</label>
                                <input type="number" min="0" name="banos" id="banos" class="form-control" placeholder="Ej. 2">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" for="resumen">Resumen corto</label>
                                <input type="text" name="resumen" id="resumen" class="form-control" placeholder="Frase breve que se muestra en la tarjeta del catálogo">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-semibold" for="descripcion">Descripción completa *</label>
                                <textarea name="descripcion" id="descripcion" rows="4" class="form-control" required placeholder="Detalla ambientes, beneficios y características de la propiedad..."></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" for="notas_importantes">Notas importantes (opcional)</label>
                                <input type="text" name="notas_importantes" id="notas_importantes" class="form-control" placeholder="Ej. No cuenta con garaje, ubicada sobre andén.">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold" for="forma_pago">Forma de pago</label>
                                <input type="text" name="forma_pago" id="forma_pago" class="form-control" placeholder="Ej. Únicamente fondos propios. Pago de contado.">
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="destacada" id="destacada" value="1">
                                    <label class="form-check-label small" for="destacada">Marcar como propiedad destacada (aparece primero)</label>
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                                <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-brand-whatsapp px-4">
                                    <i class="bi bi-save me-1"></i> Guardar propiedad
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script src="../assets/js/admin-ia.js"></script>
</body>
</html>