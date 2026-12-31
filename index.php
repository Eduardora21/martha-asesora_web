<?php
require_once __DIR__ . '/config/db.php';

$tipo = $_GET['tipo'] ?? '';
$operacion = $_GET['operacion'] ?? '';

$sql = "SELECT * FROM propiedades WHERE estado = 'Disponible'";
$params = [];

if ($tipo !== '') {
    $sql .= " AND tipo_propiedad = :tipo";
    $params[':tipo'] = $tipo;
}

if ($operacion !== '') {
    $sql .= " AND operacion = :operacion";
    $params[':operacion'] = $operacion;
}

$sql .= " ORDER BY destacada DESC, creado_en DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$propiedades = $stmt->fetchAll();

// Últimas 3 propiedades agregadas (sección separada)
$recientes = $pdo->query("
    SELECT * FROM propiedades
    WHERE estado = 'Disponible'
    ORDER BY creado_en DESC, id DESC
    LIMIT 3
")->fetchAll();

$totalActivas = (int)$pdo->query("SELECT COUNT(*) FROM propiedades WHERE estado = 'Disponible'")->fetchColumn();

$pageTitle = 'Martha Cecilia | Asesora Inmobiliaria en Ticuantepe y Managua';
include __DIR__ . '/includes/header.php';
?>

<section id="inicio" class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="hero-badge mb-3">
                    <i class="bi bi-patch-check-fill text-success"></i>
                    Carnet No. 0005-2023-A-6 · Asociada a SOVINIC
                </span>
                <h1 class="hero-title mb-3">Asesoramiento cercano para comprar, vender o alquilar tu propiedad</h1>
                <p class="hero-text mb-4">
                    Te acompaño paso a paso en la búsqueda de casas y terrenos en Ticuantepe, Managua y alrededores con trato directo, claridad y respaldo profesional.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="#propiedades" class="btn btn-light btn-lg fw-bold px-4">
                        Explorar catálogo
                    </a>
                    <a href="https://wa.link/gsfjvy" target="_blank" rel="noopener" class="btn btn-brand-whatsapp btn-lg px-4">
                        <i class="bi bi-whatsapp me-2"></i> Asesoría por WhatsApp
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-photo-frame">
                    <div class="hero-photo-wrap">
                        <img src="assets/img/foto_corporativa.jpg" alt="Martha Cecilia — Asesora Inmobiliaria">
                    </div>
                    <div class="hero-floating-card d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="fw-bold text-dark small">Martha Cecilia</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Ticuantepe y Managua</div>
                        </div>
                        <a href="https://wa.link/gsfjvy" target="_blank" rel="noopener" class="btn btn-brand-whatsapp btn-sm rounded-pill px-3 flex-shrink-0">
                            <i class="bi bi-whatsapp me-1"></i> Hablar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="band-white py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <div class="trust-icon"><i class="bi bi-houses-fill"></i></div>
                    <div>
                        <div class="trust-label"><?= $totalActivas ?> Propiedades</div>
                        <div class="trust-sub">Catálogo activo</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <div class="trust-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div>
                        <div class="trust-label">Ticuantepe y Managua</div>
                        <div class="trust-sub">Zona principal</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <div class="trust-icon"><i class="bi bi-person-badge-fill"></i></div>
                    <div>
                        <div class="trust-label">Asesora acreditada</div>
                        <div class="trust-sub">Carnet 0005-2023-A-6</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="trust-item">
                    <div class="trust-icon"><i class="bi bi-building-check"></i></div>
                    <div>
                        <div class="trust-label">Respaldo SOVINIC</div>
                        <div class="trust-sub">Alianza comercial</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección 1: Carrusel con todas las propiedades -->
<section id="propiedades" class="band-alt py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Catálogo completo</span>
                <h2 class="section-heading mb-1">Explora todas las propiedades</h2>
                <p class="text-muted mb-0">Desliza para ver casas, terrenos y opciones comerciales disponibles.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="index.php#propiedades" class="filter-bar d-flex flex-wrap gap-2 shadow-sm">
                    <select name="tipo" class="form-select form-select-sm w-auto border-0 bg-light">
                        <option value="">Todos los tipos</option>
                        <option value="Casa" <?= $tipo === 'Casa' ? 'selected' : '' ?>>Casa</option>
                        <option value="Terreno" <?= $tipo === 'Terreno' ? 'selected' : '' ?>>Terreno</option>
                        <option value="Comercial" <?= $tipo === 'Comercial' ? 'selected' : '' ?>>Comercial</option>
                    </select>
                    <select name="operacion" class="form-select form-select-sm w-auto border-0 bg-light">
                        <option value="">Compra / Alquiler</option>
                        <option value="Venta" <?= $operacion === 'Venta' ? 'selected' : '' ?>>Venta</option>
                        <option value="Alquiler" <?= $operacion === 'Alquiler' ? 'selected' : '' ?>>Alquiler</option>
                    </select>
                    <button type="submit" class="btn btn-brand-primary btn-sm px-3">Filtrar</button>
                    <?php if ($tipo !== '' || $operacion !== ''): ?>
                        <a href="index.php#propiedades" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                    <?php endif; ?>
                </form>

                <?php if (count($propiedades) > 1): ?>
                    <div class="d-none d-md-flex gap-1 ms-1">
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle carousel-nav-btn" id="carouselPrev" aria-label="Anterior">
                            <i class="bi bi-chevron-left"></i>
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle carousel-nav-btn" id="carouselNext" aria-label="Siguiente">
                            <i class="bi bi-chevron-right"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($propiedades)): ?>
            <div class="bg-white border rounded-4 text-center py-5">
                <i class="bi bi-search fs-2 text-muted d-block mb-2"></i>
                <p class="mb-0 text-muted">No se encontraron propiedades con esos filtros.</p>
            </div>
        <?php else: ?>
            <div class="properties-carousel-track" id="propertiesCarousel">
                <?php foreach ($propiedades as $prop): ?>
                    <div class="properties-carousel-item">
                        <article class="card property-card shadow-sm h-100">
                            <div class="property-img-wrap">
                                <?php if (!empty($prop['imagen_principal']) && file_exists(__DIR__ . '/' . $prop['imagen_principal'])): ?>
                                    <img src="<?= htmlspecialchars($prop['imagen_principal']) ?>" alt="<?= htmlspecialchars($prop['titulo']) ?>">
                                <?php else: ?>
                                    <i class="bi bi-house-door text-primary opacity-50 display-4"></i>
                                <?php endif; ?>
                            </div>
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="property-badges-row">
                                    <span class="tag-type"><?= htmlspecialchars($prop['tipo_propiedad']) ?></span>
                                    <span class="tag-op"><?= htmlspecialchars($prop['operacion']) ?></span>
                                </div>
                                <div class="property-price mb-1">
                                    <?= htmlspecialchars($prop['moneda']) ?> <?= number_format((float)$prop['precio'], 0) ?>
                                </div>
                                <h4 class="card-title fw-bold mb-1 h6"><?= htmlspecialchars($prop['titulo']) ?></h4>
                                <p class="property-meta mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                    <?= htmlspecialchars($prop['ubicacion']) ?>
                                </p>
                                <div class="property-specs d-flex flex-column gap-2">
                                    <div class="d-flex flex-wrap gap-2 small property-meta">
                                        <?php if (!empty($prop['area_construccion'])): ?>
                                            <span><i class="bi bi-rulers me-1"></i><?= htmlspecialchars($prop['area_construccion']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($prop['area_terreno'])): ?>
                                            <span><i class="bi bi-bounding-box me-1"></i><?= htmlspecialchars($prop['area_terreno']) ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($prop['habitaciones'])): ?>
                                            <span><i class="bi bi-door-open me-1"></i><?= (int)$prop['habitaciones'] ?> hab.</span>
                                        <?php endif; ?>
                                    </div>
                                    <a href="propiedad.php?slug=<?= urlencode($prop['slug']) ?>" class="btn btn-brand-primary btn-sm w-100">
                                        Ver detalles <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Separador: Especialización y banner -->
<section id="sobre-mi" class="band-white py-5">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-5">
                <span class="section-eyebrow">Especialización y respaldo</span>
                <h2 class="section-heading mb-3">Tu inversión en buenas manos</h2>
                <p class="text-muted mb-4">
                    Soy <strong>Martha Cecilia</strong>, asesora inmobiliaria acreditada (Carnet No. 0005-2023-A-6) asociada a <strong>SOVINIC Bienes Raíces</strong>. Conozco de cerca el mercado de Ticuantepe y Managua para ayudarte a tomar decisiones seguras.
                </p>
                <div class="row g-3">
                    <div class="col-4">
                        <div class="value-card">
                            <i class="bi bi-shield-check d-block mb-1"></i>
                            <span class="small fw-bold">Confianza</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="value-card">
                            <i class="bi bi-people-fill d-block mb-1"></i>
                            <span class="small fw-bold">Compromiso</span>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="value-card">
                            <i class="bi bi-graph-up-arrow d-block mb-1"></i>
                            <span class="small fw-bold">Resultados</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="banner-showcase">
                    <img src="assets/img/banner_informativo.jpg" alt="Banner informativo de Martha Cecilia — Asesora Inmobiliaria especialista en Ticuantepe">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sección 2: Más recientes (Diseño editorial asimétrico 1 + 2) -->
<?php if (!empty($recientes)): ?>
<?php
    $recientePrincipal = $recientes[0];
    $recientesSecundarias = array_slice($recientes, 1, 2);
?>
<section id="recientes" class="band-alt py-5">
    <div class="container">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end gap-2 mb-4 pb-3 border-bottom">
            <div>
                <span class="section-eyebrow">Recién publicadas</span>
                <h2 class="section-heading mb-0">Propiedades más recientes</h2>
            </div>
            <a href="#propiedades" class="text-decoration-none fw-semibold small" style="color: var(--brand-navy);">
                Ver todo el catálogo <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4 align-items-stretch">
            <!-- Tarjeta principal grande (izquierda) -->
            <div class="col-lg-6">
                <a href="propiedad.php?slug=<?= urlencode($recientePrincipal['slug']) ?>" class="featured-recent-card text-decoration-none d-flex flex-column justify-content-between">
                    <?php if (!empty($recientePrincipal['imagen_principal']) && file_exists(__DIR__ . '/' . $recientePrincipal['imagen_principal'])): ?>
                        <img src="<?= htmlspecialchars($recientePrincipal['imagen_principal']) ?>" alt="<?= htmlspecialchars($recientePrincipal['titulo']) ?>" class="featured-recent-bg">
                    <?php endif; ?>
                    <div class="featured-recent-overlay"></div>

                    <div class="position-relative d-flex justify-content-between align-items-start gap-2">
                        <span class="badge rounded-pill bg-dark bg-opacity-75 border border-light border-opacity-25 px-3 py-2">
                            <?= htmlspecialchars($recientePrincipal['tipo_propiedad']) ?> · <?= htmlspecialchars($recientePrincipal['operacion']) ?>
                        </span>
                        <span class="badge rounded-pill bg-success px-3 py-2">Nueva</span>
                    </div>

                    <div class="position-relative mt-auto pt-5">
                        <div class="small fw-semibold text-uppercase mb-1" style="color: #86efac; letter-spacing: 0.06em;">
                            <i class="bi bi-geo-alt-fill me-1"></i><?= htmlspecialchars($recientePrincipal['ubicacion']) ?>
                        </div>
                        <h3 class="h3 fw-bold text-white mb-2"><?= htmlspecialchars($recientePrincipal['titulo']) ?></h3>
                        <div class="fs-4 fw-bold text-white mb-2">
                            <?= htmlspecialchars($recientePrincipal['moneda']) ?> <?= number_format((float)$recientePrincipal['precio'], 0) ?>
                        </div>
                        <?php if (!empty($recientePrincipal['resumen'])): ?>
                            <p class="small text-white text-opacity-75 mb-3 ps-3 border-start border-2 border-success">
                                <?= htmlspecialchars($recientePrincipal['resumen']) ?>
                            </p>
                        <?php endif; ?>
                        <span class="fw-semibold small text-white">
                            Ver propiedad completa <i class="bi bi-arrow-right ms-1"></i>
                        </span>
                    </div>
                </a>
            </div>

            <!-- 2 tarjetas horizontales apiladas (derecha) -->
            <div class="col-lg-6 d-flex flex-column gap-4">
                <?php foreach ($recientesSecundarias as $item): ?>
                    <a href="propiedad.php?slug=<?= urlencode($item['slug']) ?>" class="secondary-recent-card text-decoration-none flex-fill d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3">
                        <div class="secondary-recent-thumb flex-shrink-0">
                            <?php if (!empty($item['imagen_principal']) && file_exists(__DIR__ . '/' . $item['imagen_principal'])): ?>
                                <img src="<?= htmlspecialchars($item['imagen_principal']) ?>" alt="<?= htmlspecialchars($item['titulo']) ?>">
                            <?php else: ?>
                                <i class="bi bi-house-door text-primary opacity-50 fs-2"></i>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex flex-column flex-grow-1">
                            <div class="small fw-semibold mb-1" style="color: var(--brand-green);">
                                <?= htmlspecialchars($item['tipo_propiedad']) ?> · <span class="text-muted fw-normal"><?= htmlspecialchars($item['operacion']) ?></span>
                            </div>
                            <h3 class="h5 fw-bold mb-1" style="color: var(--brand-navy);">
                                <?= htmlspecialchars($item['titulo']) ?>
                            </h3>
                            <p class="small text-muted mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($item['ubicacion']) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-1">
                                <span class="fw-bold fs-5" style="color: var(--brand-navy);">
                                    <?= htmlspecialchars($item['moneda']) ?> <?= number_format((float)$item['precio'], 0) ?>
                                </span>
                                <span class="small fw-semibold" style="color: var(--brand-blue);">
                                    Explorar <i class="bi bi-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="band-white py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-eyebrow">Proceso claro</span>
            <h2 class="section-heading mb-1">Cómo te acompaño</h2>
            <p class="text-muted mb-0">Tres pasos simples para concretar tu compra, venta o alquiler.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-card shadow-sm">
                    <span class="step-number">1</span>
                    <h5 class="fw-bold mb-2">Me cuentas qué buscas</h5>
                    <p class="text-muted small mb-0">Definimos zona, presupuesto y tipo de propiedad según tus metas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card shadow-sm">
                    <span class="step-number">2</span>
                    <h5 class="fw-bold mb-2">Coordinamos visita</h5>
                    <p class="text-muted small mb-0">Te muestro las opciones reales con información clara de área, precio y ubicación.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-card shadow-sm">
                    <span class="step-number">3</span>
                    <h5 class="fw-bold mb-2">Cerramos con respaldo</h5>
                    <p class="text-muted small mb-0">Te acompaño durante toda la negociación para que sea ágil y segura.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cta-band py-5">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-lg-8">
                <h3 class="fw-bold mb-2">¿Tienes una propiedad en venta o alquiler?</h3>
                <p class="mb-0 opacity-75">Conversemos para promocionarla con atención personalizada y conectarla con compradores interesados.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="https://wa.link/gsfjvy" target="_blank" rel="noopener" class="btn btn-brand-whatsapp btn-lg px-4">
                    <i class="bi bi-whatsapp me-2"></i> Escribir a Martha
                </a>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>