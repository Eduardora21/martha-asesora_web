<?php
require_once __DIR__ . '/config/db.php';

$slug = trim($_GET['slug'] ?? '');

if ($slug === '') {
    header('Location: index.php#propiedades');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM propiedades WHERE slug = :slug LIMIT 1");
$stmt->execute([':slug' => $slug]);
$prop = $stmt->fetch();

if (!$prop) {
    header('Location: index.php#propiedades');
    exit;
}

// Fotos adicionales de la galería
$stmtGal = $pdo->prepare("SELECT ruta_imagen FROM propiedad_imagenes WHERE propiedad_id = :id ORDER BY orden ASC, id ASC");
$stmtGal->execute([':id' => $prop['id']]);
$fotosExtra = $stmtGal->fetchAll(PDO::FETCH_COLUMN);

// Unimos portada + fotos extra (sin repetir la portada si ya estuviera en la galería)
$galeria = [];
if (!empty($prop['imagen_principal']) && file_exists(__DIR__ . '/' . $prop['imagen_principal'])) {
    $galeria[] = $prop['imagen_principal'];
}
foreach ($fotosExtra as $ruta) {
    if ($ruta !== $prop['imagen_principal'] && file_exists(__DIR__ . '/' . $ruta)) {
        $galeria[] = $ruta;
    }
}

// Mensaje prellenado para WhatsApp con los datos de la propiedad
$waText = "Hola Martha Cecilia, me interesa información sobre la propiedad: {$prop['titulo']} ({$prop['moneda']} " . number_format((float)$prop['precio'], 0) . ").";
$waUrl = "https://wa.me/50589855100?text=" . urlencode($waText);

// URL actual para los botones de compartir
$protocolo = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$urlActual = $protocolo . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// Otras propiedades sugeridas (excluyendo la actual)
$stmtRel = $pdo->prepare("SELECT * FROM propiedades WHERE estado = 'Disponible' AND id != :id ORDER BY destacada DESC, creado_en DESC LIMIT 3");
$stmtRel->execute([':id' => $prop['id']]);
$relacionadas = $stmtRel->fetchAll();

$pageTitle = $prop['titulo'] . ' | Martha Cecilia — Asesora Inmobiliaria';
include __DIR__ . '/includes/header.php';
?>

<section class="breadcrumb-bar py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-light mb-0 small align-items-center">
                <li class="breadcrumb-item">
                    <a href="index.php"><i class="bi bi-house-door-fill me-1"></i>Inicio</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="index.php#propiedades">Propiedades</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= htmlspecialchars($prop['titulo']) ?>
                </li>
            </ol>
        </nav>
    </div>
</section>

<section class="band-white py-4 py-md-5">
    <div class="container">
        <div class="row g-4">
            <!-- Columna principal -->
            <div class="col-lg-8">
                <div class="bg-white border rounded-4 overflow-hidden shadow-sm mb-4">
                    <div class="detail-img-wrap">
                        <?php if (!empty($galeria)): ?>
                            <img id="fotoPrincipal" src="<?= htmlspecialchars($galeria[0]) ?>" alt="<?= htmlspecialchars($prop['titulo']) ?>">
                        <?php else: ?>
                            <i class="bi bi-house-door text-primary opacity-50 display-1"></i>
                        <?php endif; ?>
                    </div>

                    <?php if (count($galeria) > 1): ?>
                        <div class="gallery-thumbs p-3 border-top bg-light d-flex flex-wrap gap-2">
                            <?php foreach ($galeria as $index => $ruta): ?>
                                <button type="button"
                                        class="gallery-thumb-btn <?= $index === 0 ? 'active' : '' ?>"
                                        data-src="<?= htmlspecialchars($ruta) ?>"
                                        aria-label="Ver foto <?= $index + 1 ?>">
                                    <img src="<?= htmlspecialchars($ruta) ?>" alt="Miniatura <?= $index + 1 ?>">
                                    <?php if ($index === 0): ?>
                                        <span class="thumb-badge">Portada</span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white border rounded-4 shadow-sm p-4 mb-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="tag-type"><?= htmlspecialchars($prop['tipo_propiedad']) ?></span>
                        <span class="tag-op"><?= htmlspecialchars($prop['operacion']) ?></span>
                        <?php if ($prop['estado'] !== 'Disponible'): ?>
                            <span class="badge bg-secondary rounded-pill"><?= htmlspecialchars($prop['estado']) ?></span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h3 fw-bold text-dark mb-2"><?= htmlspecialchars($prop['titulo']) ?></h1>
                    <p class="text-muted mb-4">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                        <?= htmlspecialchars($prop['ubicacion']) ?>
                    </p>

                    <h2 class="h5 fw-bold mb-2">Descripción</h2>
                    <p class="text-muted mb-4"><?= nl2br(htmlspecialchars($prop['descripcion'])) ?></p>

                    <?php if (!empty($prop['notas_importantes'])): ?>
                        <div class="alert alert-warning border-0 rounded-3 d-flex gap-2 align-items-start mb-4">
                            <i class="bi bi-info-circle-fill mt-1"></i>
                            <div>
                                <div class="fw-bold small mb-1">Información importante</div>
                                <div class="small"><?= htmlspecialchars($prop['notas_importantes']) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="border-top pt-3">
                        <div class="small text-muted mb-1">Forma de pago</div>
                        <div class="fw-semibold"><?= htmlspecialchars($prop['forma_pago'] ?: 'Consultar opciones de pago') ?></div>
                    </div>
                </div>
            </div>

            <!-- Columna lateral de contacto y ficha rápida -->
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 shadow-sm p-4">
                    <div class="small text-muted mb-1">Precio</div>
                    <div class="display-6 fw-bold mb-3" style="color: var(--brand-navy);">
                        <?= htmlspecialchars($prop['moneda']) ?> <?= number_format((float)$prop['precio'], 0) ?>
                    </div>

                    <div class="row g-2 mb-4">
                        <?php if (!empty($prop['area_construccion'])): ?>
                            <div class="col-6">
                                <div class="spec-tile">
                                    <i class="bi bi-rulers text-primary me-1"></i>
                                    <span class="small fw-semibold"><?= htmlspecialchars($prop['area_construccion']) ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($prop['area_terreno'])): ?>
                            <div class="col-6">
                                <div class="spec-tile">
                                    <i class="bi bi-bounding-box text-primary me-1"></i>
                                    <span class="small fw-semibold"><?= htmlspecialchars($prop['area_terreno']) ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($prop['habitaciones'])): ?>
                            <div class="col-6">
                                <div class="spec-tile">
                                    <i class="bi bi-door-open text-primary me-1"></i>
                                    <span class="small fw-semibold"><?= (int)$prop['habitaciones'] ?> hab.</span>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($prop['banos'])): ?>
                            <div class="col-6">
                                <div class="spec-tile">
                                    <i class="bi bi-droplet text-primary me-1"></i>
                                    <span class="small fw-semibold"><?= (int)$prop['banos'] ?> baño<?= (int)$prop['banos'] > 1 ? 's' : '' ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener" class="btn btn-brand-whatsapp btn-lg rounded-pill">
                            <i class="bi bi-whatsapp me-2"></i> Consultar por WhatsApp
                        </a>
                        <a href="tel:+50589855100" class="btn btn-outline-secondary rounded-pill">
                            <i class="bi bi-telephone me-2"></i> Llamar: 8985-5100
                        </a>
                    </div>

                    <div class="border-top pt-3 d-flex align-items-center gap-3">
                        <img src="assets/img/foto_corporativa.jpg" alt="Martha Cecilia" class="rounded-circle border" style="width: 48px; height: 48px; object-fit: cover; object-position: top;">
                        <div class="lh-sm">
                            <div class="fw-bold small">Martha Cecilia</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Asesora Inmobiliaria · Carnet 0005-2023-A-6</div>
                        </div>
                    </div>
                </div>

                <div class="bg-white border rounded-4 shadow-sm p-4 mt-4">
                    <h2 class="h6 fw-bold mb-3" style="color: var(--brand-navy);">Compartir esta propiedad</h2>
                    <div class="d-grid gap-2">
                        <button type="button" id="btnCopiarEnlace" class="btn btn-outline-primary btn-sm rounded-pill">
                            <i class="bi bi-link-45deg me-1"></i> Copiar enlace
                        </button>
                        <div class="d-flex gap-2">
                            <a href="https://wa.me/?text=<?= urlencode($prop['titulo'] . ' - ' . $urlActual) ?>"
                               target="_blank" rel="noopener"
                               class="btn btn-outline-success btn-sm rounded-pill flex-fill">
                                <i class="bi bi-whatsapp me-1"></i> WhatsApp
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($urlActual) ?>"
                               target="_blank" rel="noopener"
                               class="btn btn-outline-secondary btn-sm rounded-pill flex-fill">
                                <i class="bi bi-facebook me-1"></i> Facebook
                            </a>
                        </div>
                    </div>
                </div>

                <div class="bg-white border rounded-4 shadow-sm p-4 mt-4">
                    <h2 class="h6 fw-bold mb-3" style="color: var(--brand-navy);">Atención y respaldo</h2>
                    <ul class="list-unstyled small text-muted mb-3 d-grid gap-2">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span>Trato directo y visitas con previa cita.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span>Información clara de área, precio y forma de pago.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                            <span>Respaldo comercial de <strong>SOVINIC Bienes Raíces</strong>.</span>
                        </li>
                    </ul>
                    <div class="border-top pt-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Claro:</span>
                            <a href="tel:+50586340669" class="fw-semibold text-decoration-none text-dark">8634-0669</a>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Tigo:</span>
                            <a href="tel:+50589855100" class="fw-semibold text-decoration-none text-dark">8985-5100</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($relacionadas)): ?>
<section class="band-alt py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="section-eyebrow">Más opciones</span>
                <h2 class="section-heading h4 mb-0">Otras propiedades disponibles</h2>
            </div>
            <a href="index.php#propiedades" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Ver todas</a>
        </div>
        <div class="row g-4">
            <?php foreach ($relacionadas as $item): ?>
                <div class="col-md-4">
                    <article class="card property-card shadow-sm h-100">
                        <div class="property-img-wrap">
                            <?php if (!empty($item['imagen_principal']) && file_exists(__DIR__ . '/' . $item['imagen_principal'])): ?>
                                <img src="<?= htmlspecialchars($item['imagen_principal']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>">
                            <?php else: ?>
                                <i class="bi bi-house-door text-primary opacity-50 display-4"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="property-price mb-1">
                                <?= htmlspecialchars($item['moneda']) ?> <?= number_format((float)$item['precio'], 0) ?>
                            </div>
                            <h3 class="h6 fw-bold mb-1"><?= htmlspecialchars($item['titulo']) ?></h3>
                            <p class="property-meta mb-3">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                <?= htmlspecialchars($item['ubicacion']) ?>
                            </p>
                            <a href="propiedad.php?slug=<?= urlencode($item['slug']) ?>" class="btn btn-brand-primary btn-sm rounded-pill w-100 mt-auto">
                                Ver detalles
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-band py-5">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">¿Buscas otra opción en Ticuantepe o Managua?</h3>
                <p class="mb-0 opacity-75">Cuéntame qué necesitas y te asesoro de forma directa para encontrar la propiedad ideal para ti.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="https://wa.link/gsfjvy" target="_blank" rel="noopener" class="btn btn-brand-whatsapp btn-lg rounded-pill px-4">
                    <i class="bi bi-whatsapp me-2"></i> Escribir a Martha
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>