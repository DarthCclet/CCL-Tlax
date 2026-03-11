<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-compacto modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="chatModalLabel">
                    <i class="bi bi-chat-dots-fill me-2"></i> Asistente Virtual
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body chatbot-body" id="chatbotBody">

                <div class="mensaje-bot">
                    <p>Hola, ¿En que podemos ayudarte?</p>
                    <div class="chatbot-options" id="chatbotOptions">
                        <button class="chatbot-btn-option" data-opcion="asesoría">Asesorías</button>
                        <button class="chatbot-btn-option" data-opcion="horario">Horarios</button>
                        <button class="chatbot-btn-option" data-opcion="contacto">Contacto</button>
                        <button class="chatbot-btn-option" data-opcion="ubicación">Ubicación</button>
                        <button class="chatbot-btn-option" data-opcion="cita">Citas</button>
                    </div>
                </div>

            </div>

            <div class="modal-footer chatbot-input">
                <input type="text" placeholder="Escribe un mensaje..." id="chatInput">
                <button class="chatbot-send" id="chatSend"><i class="fa-solid fa-paper-plane"></i></button>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    // --- 1. Seleccionar Elementos del DOM ---
    // ¡Estos IDs ahora están DENTRO de tu modal y funcionarán!
    const chatbotBody = document.getElementById('chatbotBody');
    const chatbotOptions = document.getElementById('chatbotOptions');
    const chatInput = document.getElementById('chatInput');
    const chatSend = document.getElementById('chatSend');

    // (Asegúrate de que no haya selectores para 'chatbotBtn' o 'chatbotClose')

    // --- 2. Base de Datos de Respuestas (Palabras Clave) ---
    const respuestas = {
        "asesoría": "Claro, para asesorías laborales puedes visitar nuestra sección de 'Asesorías' o describir tu caso aquí.",
        "horario": "Nuestro horario de atención es de lunes a viernes, de 9:00 a 17:00 horas.",
        "contacto": "Puedes contactarnos al teléfono <a href='tel:2464671621'>246-467-1621</a> o por correo a <a href='mailto:contacto@ccltlax.gob.mx'>contacto@ccltlax.gob.mx</a>.",
        "ubicación": "Nos encontramos en Tlaxcala. Puedes ver la dirección exacta en nuestra sección de 'Contacto'.",
        "cita": "Para agendar una cita, por favor, visita la sección de 'Solicitudes' en nuestro sitio web.",
        "gracias": "¡De nada! Estoy aquí para ayudarte si tienes más preguntas.",
        "hola": "¡Hola! ¿En qué puedo ayudarte?"
    };

    // --- 3. Lógica para Abrir y Cerrar el Chatbot ---
    // ¡¡BORRADO!! Bootstrap se encarga de esto
    // con 'data-bs-toggle="modal"' y 'data-bs-dismiss="modal"'.

    // --- 4. Función para Agregar Mensajes a la Ventana ---
    function agregarMensaje(texto, remitente) {
        if (!chatbotBody) return; // Seguridad por si el modal no está en la página
        const divMensaje = document.createElement('div');
        divMensaje.classList.add(remitente === 'usuario' ? 'mensaje-usuario' : 'mensaje-bot');
        divMensaje.innerHTML = texto; // Usamos innerHTML para permitir enlaces
        chatbotBody.appendChild(divMensaje);
        chatbotBody.scrollTop = chatbotBody.scrollHeight; // Auto-scroll
    }

    // --- 5. Lógica para Botones de Opciones ---
    if (chatbotOptions) {
        chatbotOptions.addEventListener('click', function(e) {
            if (e.target.classList.contains('chatbot-btn-option')) {
                const opcion = e.target.dataset.opcion;
                const textoUsuario = e.target.textContent;

                agregarMensaje(textoUsuario, 'usuario');

                setTimeout(() => {
                    const respuesta = respuestas[opcion] || "Lo siento, no tengo información sobre eso.";
                    agregarMensaje(respuesta, 'bot');
                }, 500);
            }
        });
    }

    // --- 6. Lógica para Envío de Mensajes del Usuario ---
    function procesarEntradaUsuario() {
        if (!chatInput) return;
        const mensaje = chatInput.value.trim();
        if (mensaje === '') return;

        agregarMensaje(mensaje, 'usuario');
        chatInput.value = '';

        const mensajeLower = mensaje.toLowerCase();
        let respuestaBot = "Lo siento, no entendí tu pregunta. Intenta usar una de las opciones o contacta con nosotros directamente.";

        // Búsqueda de palabras clave
        for (const clave in respuestas) {
            if (mensajeLower.includes(clave)) {
                respuestaBot = respuestas[clave];
                break;
            }
        }

        setTimeout(() => {
            agregarMensaje(respuestaBot, 'bot');
        }, 500);
    }

    if (chatSend && chatInput) {
        chatSend.addEventListener('click', procesarEntradaUsuario);
        chatInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                procesarEntradaUsuario();
            }
        });
    }
});
</script>

<style>

    :root {
    --chatbot-primary: var(--color-main, #2d5a3d);
    --chatbot-bg: var(--color-bg, #ffffff);
    --chatbot-body-bg: var(--color-surface, #f5f5f5);
    --chatbot-bot-bg: var(--color-raised, #ffffff);
    --chatbot-user-bg: var(--chatbot-primary);
    --chatbot-bot-text: var(--color-text, #1a1a1a);
    --chatbot-user-text: var(--color-bg, #ffffff);
    --chatbot-border: var(--color-border, #e0e0e0);
    --chatbot-radius: var(--radius-md, 8px);
    --chatbot-radius-lg: var(--radius-lg, 12px);
    --chatbot-spacing: var(--spacing-md, 1rem);
    --chatbot-shadow: var(--shadow-md, 0 4px 16px rgba(0, 0, 0, 0.12));
    }

    /* 1. Ancho personalizado (como pediste antes) */
.modal-compacto {
    max-width: 400px;
}

/* 2. Aplicar colores al modal */
#chatModal .modal-content {
    background-color: var(--chatbot-bg);
    border: 1px solid var(--chatbot-border);
    border-radius: var(--chatbot-radius-lg);
    box-shadow: var(--chatbot-shadow);
}

#chatModal .modal-header {
    background-color: var(--chatbot-primary);
    color: var(--chatbot-user-text);
    border-bottom: none; /* Quitamos la línea de Bootstrap */
    padding: var(--chatbot-spacing);
}

#chatModal .modal-header .modal-title {
    font-size: 1.15rem;
    font-weight: 600;
}

#chatModal .modal-header .btn-close {
    /* Esto ayuda a que la 'x' se vea bien en fondos oscuros */
    filter: invert(1) grayscale(100%) brightness(200%);
}

/* 3. Cuerpo del Chat (Mensajes) */
.chatbot-body {
    background-color: var(--chatbot-body-bg);
    height: 400px; /* Altura fija para el chat */
    overflow-y: auto; /* Scroll! */
    padding: var(--chatbot-spacing);
    display: flex;
    flex-direction: column;
    gap: var(--chatbot-spacing);
}

/* 4. Input en el Footer */
.chatbot-input {
    display: flex;
    gap: 8px; /* Espacio entre input y botón */
    background-color: var(--chatbot-bg);
    border-top: 1px solid var(--chatbot-border);
    padding: var(--chatbot-spacing);
}

.chatbot-input input {
    flex-grow: 1;
    border: 1px solid var(--chatbot-border);
    border-radius: var(--chatbot-radius);
    padding: 10px;
    font-size: 1rem;
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
}

.chatbot-input input:focus {
    outline: none;
    border-color: var(--chatbot-primary);
    box-shadow: 0 0 0 3px var(--chatbot-primary, #2d5a3d)33;
}

.chatbot-send {
    background-color: var(--chatbot-primary);
    color: var(--chatbot-user-text);
    border: none;
    border-radius: var(--chatbot-radius);
    width: 45px;
    flex-shrink: 0; /* Evita que se encoja */
    cursor: pointer;
    font-size: 1.1rem;
    transition: opacity var(--transition-fast, 0.2s) ease;
}

.chatbot-send:hover {
    opacity: 0.85;
}


/*
 * ============================================
 * (ESTILOS REUTILIZADOS - No cambian)
 * ============================================
 */

/* 5. Burbujas de Chat (Idénticas) */
.mensaje-bot,
.mensaje-usuario {
    padding: 10px 14px;
    border-radius: var(--chatbot-radius);
    max-width: 85%;
    word-wrap: break-word;
    line-height: 1.4;
    transition: background-color var(--transition-base), color var(--transition-base);
}

.mensaje-bot {
    background-color: var(--chatbot-bot-bg);
    color: var(--chatbot-bot-text);
    align-self: flex-start;
    border: 1px solid var(--chatbot-border);
}

.mensaje-usuario {
    background-color: var(--chatbot-user-bg);
    color: var(--chatbot-user-text);
    align-self: flex-end;
}

.mensaje-bot p { margin: 0 0 var(--chatbot-spacing) 0; }
.mensaje-bot a { color: var(--chatbot-primary); font-weight: 600; }
.mensaje-usuario a { color: var(--chatbot-user-text); font-weight: 600; }

/* 6. Botones de Opciones (Idénticos) */
.chatbot-options {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.chatbot-btn-option {
    background-color: var(--chatbot-bg);
    border: 1px solid var(--chatbot-primary);
    color: var(--chatbot-primary);
    padding: 8px 12px;
    border-radius: var(--chatbot-radius);
    cursor: pointer;
    font-size: 0.9rem;
    font-weight: 500;
    transition: all var(--transition-fast, 0.2s) ease;
}

.chatbot-btn-option:hover {
    background-color: var(--chatbot-primary);
    color: var(--chatbot-user-text);
}
</style>
