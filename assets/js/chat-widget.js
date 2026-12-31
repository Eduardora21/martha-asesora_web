document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('mcChatWidget')) return;

    const widgetHTML = `
        <div id="mcChatWidget" class="mc-chat-widget">
            <div class="mc-chat-window shadow-lg" id="mcChatWindow" aria-hidden="true">
                <div class="mc-chat-header">
                    <div class="d-flex align-items-center gap-2">
                        <div class="mc-chat-avatar">
                            <i class="bi bi-robot"></i>
                        </div>
                        <div class="lh-sm">
                            <div class="fw-bold small text-white">Asistente de Martha</div>
                            <div class="text-white-50" style="font-size: 0.72rem;">En línea · Catálogo real</div>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white btn-sm" id="mcChatClose" aria-label="Cerrar chat"></button>
                </div>

                <div class="mc-chat-body" id="mcChatBody">
                    <div class="mc-chat-msg mc-bot">¡Hola! Soy el asistente virtual de <strong>Martha Cecilia</strong>. Pregúntame por casas, terrenos, precios o zonas disponibles.</div>
                    <div class="mc-chat-chips" id="mcChatChips">
                        <button type="button" class="mc-chip" data-q="¿Qué casas tienen en Managua?">Casas en Managua</button>
                        <button type="button" class="mc-chip" data-q="¿Hay terrenos disponibles?">Terrenos disponibles</button>
                        <button type="button" class="mc-chip" data-q="¿Cómo contacto a Martha?">Contacto</button>
                    </div>
                </div>

                <form class="mc-chat-footer" id="mcChatForm">
                    <input type="text" id="mcChatInput" class="form-control form-control-sm" placeholder="Escribe tu consulta..." autocomplete="off" required>
                    <button type="submit" class="btn btn-brand-whatsapp btn-sm px-3" id="mcChatSend" aria-label="Enviar">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </form>
            </div>

            <button type="button" class="mc-chat-toggle" id="mcChatToggle" aria-label="Abrir asistente virtual">
                <span class="mc-toggle-icon">
                    <i class="bi bi-robot"></i>
                </span>
                <span class="mc-toggle-text">Asistente IA</span>
                <span class="mc-toggle-dot" aria-hidden="true"></span>
            </button>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', widgetHTML);

    const chatWindow = document.getElementById('mcChatWindow');
    const chatToggle = document.getElementById('mcChatToggle');
    const chatClose = document.getElementById('mcChatClose');
    const chatBody = document.getElementById('mcChatBody');
    const chatForm = document.getElementById('mcChatForm');
    const chatInput = document.getElementById('mcChatInput');
    const chatChips = document.querySelectorAll('.mc-chip');

    const toggleChat = () => {
        const abierto = chatWindow.classList.toggle('open');
        chatWindow.setAttribute('aria-hidden', abierto ? 'false' : 'true');
        if (abierto) {
            chatInput.focus();
        }
    };

    chatToggle.addEventListener('click', toggleChat);
    chatClose.addEventListener('click', toggleChat);

    const agregarMensaje = (texto, clase) => {
        const div = document.createElement('div');
        div.className = `mc-chat-msg ${clase}`;
        div.textContent = texto;
        chatBody.appendChild(div);
        chatBody.scrollTop = chatBody.scrollHeight;
        return div;
    };

    const enviarConsulta = async (pregunta) => {
        const texto = pregunta.trim();
        if (!texto) return;

        agregarMensaje(texto, 'mc-user');
        chatInput.value = '';

        const typing = agregarMensaje('Escribiendo...', 'mc-bot mc-typing');

        try {
            const resp = await fetch('/api/chat.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mensaje: texto })
            });

            const rawText = await resp.text();
            typing.remove();

            let data = null;
            try {
                data = JSON.parse(rawText);
            } catch (parseErr) {
                console.error('Respuesta no válida de api/chat.php:', rawText);
                agregarMensaje('Error de respuesta del servidor. Revisa la consola (F12) o escríbele a Martha al 8985-5100.', 'mc-bot');
                return;
            }

            if (data && data.respuesta) {
                agregarMensaje(data.respuesta, 'mc-bot');
            } else {
                agregarMensaje('No pude procesar tu consulta. Escríbele a Martha Cecilia al 8985-5100.', 'mc-bot');
            }
        } catch (err) {
            typing.remove();
            console.error('Error al llamar a api/chat.php:', err);
            agregarMensaje('Error de conexión. Puedes escribirle directo a Martha Cecilia al WhatsApp 8985-5100.', 'mc-bot');
        }
    };

    chatForm.addEventListener('submit', (e) => {
        e.preventDefault();
        enviarConsulta(chatInput.value);
    });

    chatChips.forEach((chip) => {
        chip.addEventListener('click', () => {
            enviarConsulta(chip.dataset.q || chip.textContent);
        });
    });
});