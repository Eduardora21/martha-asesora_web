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

<section id="propiedades" class="band-alt py-5">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Catálogo actualizado</span>
                <h2 class="section-heading mb-1">Propiedades disponibles</h2>
                <p class="text-muted mb-0">Casas y terrenos seleccionados para vivienda o inversión en Nicaragua.</p>
            </div>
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
        </div>

        <?php if (empty($propiedades)): ?>
            <div class="bg-white border rounded-4 text-center py-5">
                <i class="bi bi-search fs-2 text-muted d-block mb-2"></i>
                <p class="mb-0 text-muted">No se encontraron propiedades con esos filtros.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($propiedades as $prop): ?>
                    <div class="col-md-6 col-xl-3">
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

<section class="band-alt py-5">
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