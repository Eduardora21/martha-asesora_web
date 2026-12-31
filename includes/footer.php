<footer class="site-footer py-5">
        <div class="container">
            <div class="row gy-4 align-items-start">
                <!-- Columna 1: Marca y teléfonos -->
                <div class="col-lg-5">
                    <h5 class="text-white fw-bold mb-1">Martha Cecilia</h5>
                    <p class="footer-meta mb-2">Asesora Inmobiliaria · Carnet No. 0005-2023-A-6</p>
                    <p class="footer-meta small mb-3">
                        Asociada a <strong>SOVINIC Bienes Raíces</strong> — Especialista en propiedades en Ticuantepe y Managua.
                    </p>
                    <div class="d-flex flex-column gap-2 small">
                        <a href="tel:+50586340669" class="footer-link">
                            <i class="bi bi-telephone me-2 text-success"></i> Claro: 8634-0669
                        </a>
                        <a href="tel:+50589855100" class="footer-link">
                            <i class="bi bi-telephone me-2 text-success"></i> Tigo: 8985-5100
                        </a>
                        <a href="https://wa.link/gsfjvy" target="_blank" rel="noopener" class="footer-link">
                            <i class="bi bi-whatsapp me-2 text-success"></i> WhatsApp directo
                        </a>
                    </div>
                </div>

                <!-- Columna 2: Formulario rápido hacia Gmail -->
                <div class="col-lg-7">
                    <div class="footer-contact-card">
                        <h6 class="text-white fw-bold mb-1">Envíame un correo directo</h6>
                        <p class="footer-meta small mb-3">Escribe tu consulta y se abrirá en Gmail listo para enviar.</p>
                        <form id="footerGmailForm" data-destino="martha@marthacecilia.com" class="row g-2">
                            <div class="col-12">
                                <input type="text"
                                       id="footerCorreoAsunto"
                                       class="form-control footer-input"
                                       placeholder="Asunto (ej. Consulta sobre terreno en Ticuantepe)"
                                       required>
                            </div>
                            <div class="col-12">
                                <textarea id="footerCorreoMensaje"
                                          rows="3"
                                          class="form-control footer-input"
                                          placeholder="Escribe tu mensaje, nombre y teléfono de contacto..."
                                          required></textarea>
                            </div>
                            <div class="col-12 d-flex justify-content-end pt-1">
                                <button type="submit" class="btn btn-brand-whatsapp px-4">
                                    <i class="bi bi-envelope-paper-fill me-2"></i> Enviar por Gmail
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <hr class="footer-divider my-4">
            <div class="text-center small footer-meta">
                <span>
                    <a href="admin/login.php" class="text-reset text-decoration-none" style="cursor: default;">&copy;</a>
                    <?= date('Y') ?> Martha Cecilia — Asesoría Inmobiliaria.
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/chat-widget.js"></script>
</body>
</html>