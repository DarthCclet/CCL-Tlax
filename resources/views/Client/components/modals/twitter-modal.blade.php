<!-- Modal de Twitter/Redes Sociales -->
<div class="modal fade" id="twitterModal" tabindex="-1" aria-labelledby="twitterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-compacto">
        <div class="modal-content social-modal-content">
            <!-- Header with dark mode support -->
            <div class="modal-header social-modal-header">
                <h5 class="modal-title social-modal-title" id="twitterModalLabel">
                    <i class="bi bi-twitter me-2"></i>Twitter
                </h5>
                <button type="button" class="btn-close social-btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <!-- Controlled height container with scroll for Twitter widget -->
            <div class="modal-body p-0 social-modal-body">
                <div class="social-widget-container">
                    <div class="elfsight-app-5d3514ad-4fc3-4d7e-a818-f30a9ebf2c9f" data-elfsight-app-lazy></div>
                </div>
            </div>

            <!-- Footer with responsive button layout -->
            <div class="modal-footer social-modal-footer">
                <a href="https://twitter.com/centroconciliacionlaboraltlax"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-primary social-btn-primary">
                    <i class="bi bi-box-arrow-up-right me-2"></i>
                    <span class="d-none d-sm-inline">Abrir </span>Twitter
                </a>
                <button type="button" class="btn btn-secondary social-btn-secondary" data-bs-dismiss="modal">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Script para cargar el widget de Elfsight -->
<script src="https://static.elfsight.com/platform/platform.js" data-use-service-core defer></script>

<style>
    /* Responsive modal sizing - mantener compacto */
#twitterModal .modal-dialog {
  margin: 1rem auto;
  width: 90%;
  max-width: 400px; /* Reducido para mantener el modal compacto */
  display: flex;
  align-items: center;
  min-height: calc(100% - 2rem);
}

/* Breakpoints para diferentes tamaños de pantalla - más compacto */
@media (min-width: 576px) {
  #twitterModal .modal-dialog {
    max-width: 450px; /* Reducido de 500px */
  }
}

@media (min-width: 768px) {
  #twitterModal .modal-dialog {
    max-width: 500px; /* Reducido de 600px para mantener compacto */
  }
}

/* Eliminado el breakpoint de 992px para no hacer el modal muy ancho */

/* Aplicando el mismo estilo compacto que el modal de Facebook */

/* Responsive modal width - compacto pero adaptable */
.modal-compacto {
  max-width: 95%; /* Móviles pequeños */
  margin: 0.5rem;
}

@media (min-width: 576px) {
  .modal-compacto {
    max-width: 450px; /* Tablets y superior */
    margin: 1.75rem auto;
  }
}

@media (min-width: 768px) {
  .modal-compacto {
    max-width: 500px; /* Desktop - no muy ancho */
  }
}

/* Contenido principal del modal con mejor soporte de modo oscuro */
#twitterModal .modal-content {
  background-color: var(--color-bg);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

/* Header styling with dark mode */
.social-modal-content {
  background-color: var(--color-bg, #ffffff);
  border: 1px solid var(--color-border, #dee2e6);
  border-radius: 12px;
  box-shadow: var(--shadow-xl, 0 16px 48px rgba(0, 0, 0, 0.15));
  overflow: hidden;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

/* Encabezado */
#twitterModal .modal-header {
  background-color: var(--color-surface);
  border-bottom: 1px solid var(--color-border);
  padding: 1rem 1.25rem;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

.social-modal-header {
  background-color: var(--color-surface, #f8f9fa);
  border-bottom: 1px solid var(--color-border, #dee2e6);
  padding: 1rem 1.25rem;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

#twitterModal .modal-title {
  color: var(--color-main);
  font-weight: 600;
  font-size: 1.15rem;
  transition: color 0.3s ease;
}

.social-modal-title {
  color: var(--color-main, #4a9d6f);
  font-weight: 600;
  font-size: 1.15rem;
  margin: 0;
  transition: color 0.3s ease;
}

/* Botón de cerrar con soporte completo para modo oscuro */
#twitterModal .btn-close {
  background-color: transparent;
  border: none;
  opacity: 0.7;
  transition: opacity 0.3s ease;
}

#twitterModal .btn-close:hover {
  opacity: 1;
}

/* Modo oscuro - invertir el color del botón de cerrar */
[data-theme="dark"] #twitterModal .btn-close {
  filter: invert(1) grayscale(100%) brightness(200%);
}

/* Dark mode close button fix */
.social-btn-close {
  background-color: transparent;
  border: none;
  opacity: 0.6;
  transition: opacity 0.3s ease;
}

.social-btn-close:hover {
  opacity: 1;
}

/* Dark mode close button - invierte el color para que sea visible */
[data-theme="dark"] .social-btn-close {
  filter: invert(1) grayscale(100%) brightness(200%);
}

/* Body with controlled height and scroll */
.social-modal-body {
  background-color: var(--color-bg, #ffffff);
  max-height: 70vh;
  overflow-y: auto;
  transition: background-color 0.3s ease;
}

/* Contenedor del widget responsive con control de altura */
.twitter-widget-container {
  width: 100%;
  min-height: 350px;
  max-height: 500px;
  background-color: var(--color-surface);
  overflow-y: auto;
  overflow-x: hidden;
  transition: background-color 0.3s ease;
}

/* Widget container with height control to prevent expansion */
.social-widget-container {
  width: 100%;
  min-height: 400px;
  max-height: 600px;
  overflow-y: auto;
  overflow-x: hidden;
  background-color: var(--color-surface, #f8f9fa);
  padding: 1rem;
  transition: background-color 0.3s ease;
}

/* Control del widget de Elfsight para prevenir expansión */
.twitter-widget-container > div {
  width: 100% !important;
  max-width: 100% !important;
}

/* Control del widget de Elfsight */
.social-widget-container > div {
  width: 100% !important;
  max-width: 100% !important;
}

/* Responsive widget height */
@media (min-width: 576px) {
  .twitter-widget-container {
    min-height: 400px;
  }
}

/* Estilos para el contenido del widget en modo oscuro */
[data-theme="dark"] .social-widget-container {
  background-color: var(--color-surface, #1a1a1a);
}

/* Footer styling with dark mode */
.social-modal-footer {
  background-color: var(--color-surface, #f8f9fa);
  border-top: 1px solid var(--color-border, #dee2e6);
  padding: 1rem 1.25rem;
  gap: 0.5rem;
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-end;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

/* Pie de página */
#twitterModal .modal-footer {
  background-color: var(--color-surface);
  border-top: 1px solid var(--color-border);
  gap: 0.5rem;
  padding: 1rem 1.25rem;
  transition: background-color 0.3s ease, border-color 0.3s ease;
  flex-wrap: wrap; /* Permite que los botones se apilen en móviles */
}

/* Responsive footer buttons */
@media (max-width: 575px) {
  .social-modal-footer {
    flex-direction: column;
  }

  .social-modal-footer .btn {
    width: 100%;
  }
}

/* Botones responsive en móviles */
@media (max-width: 575px) {
  #twitterModal .modal-footer {
    flex-direction: column;
  }

  #twitterModal .modal-footer .btn {
    width: 100%;
  }
}

/* Primary button with dark mode support */
.social-btn-primary {
  background-color: var(--color-main, #4a9d6f);
  border-color: var(--color-main, #4a9d6f);
  color: #ffffff;
  font-weight: 500;
  padding: 0.5rem 1rem;
  transition: all 0.3s ease;
}

#twitterModal .btn-primary {
  background-color: var(--color-main);
  border-color: var(--color-main);
  color: #ffffff;
  font-weight: 500;
  transition: all 0.2s ease;
}

.social-btn-primary:hover {
  background-color: var(--color-accent-turquoise, #2ec4b6);
  border-color: var(--color-accent-turquoise, #2ec4b6);
  color: #ffffff;
  transform: translateY(-1px);
  box-shadow: var(--shadow-sm, 0 2px 8px rgba(0, 0, 0, 0.15));
}

#twitterModal .btn-primary:hover {
  background-color: color-mix(in srgb, var(--color-main) 85%, #000000);
  border-color: color-mix(in srgb, var(--color-main) 85%, #000000);
  transform: translateY(-1px);
}

.social-btn-primary:active {
  transform: translateY(0);
}

/* Secondary button with dark mode support */
.social-btn-secondary {
  background-color: var(--color-raised, #e9ecef);
  border-color: var(--color-border, #dee2e6);
  color: var(--color-text-secondary, #6c757d);
  font-weight: 500;
  padding: 0.5rem 1rem;
  transition: all 0.3s ease;
}

#twitterModal .btn-secondary {
  background-color: var(--color-raised);
  border-color: var(--color-border);
  color: var(--color-text-secondary);
  font-weight: 500;
  transition: all 0.2s ease;
}

.social-btn-secondary:hover {
  background-color: var(--color-surface, #f8f9fa);
  border-color: var(--color-border, #dee2e6);
  color: var(--color-text, #212529);
}

#twitterModal .btn-secondary:hover {
  background-color: var(--color-surface);
  border-color: var(--color-border);
  color: var(--color-text);
}

[data-theme="dark"] .social-btn-secondary {
  background-color: var(--color-raised, #242424);
  border-color: var(--color-border, #333333);
  color: var(--color-text-secondary, #a0a0a0);
}

[data-theme="dark"] .social-btn-secondary:hover {
  background-color: var(--color-surface, #1a1a1a);
  color: var(--color-text, #e8e8e8);
}

/* Mejora visual del ícono de Twitter */
#twitterModal .bi-twitter {
  color: #1da1f2; /* Color oficial de Twitter */
}

[data-theme="dark"] #twitterModal .bi-twitter {
  color: #4ab3f4; /* Versión más clara para modo oscuro */
}

/* Custom scrollbar for better UX */
.social-modal-body::-webkit-scrollbar,
.social-widget-container::-webkit-scrollbar {
  width: 8px;
}

/* Custom scrollbar para mejor UX */
.twitter-widget-container::-webkit-scrollbar {
  width: 8px;
}

.social-modal-body::-webkit-scrollbar-track,
.social-widget-container::-webkit-scrollbar-track {
  background: var(--color-surface, #f8f9fa);
}

/* Custom scrollbar para mejor UX */
.twitter-widget-container::-webkit-scrollbar-track {
  background: var(--color-surface);
}

.social-modal-body::-webkit-scrollbar-thumb,
.social-widget-container::-webkit-scrollbar-thumb {
  background: var(--color-border, #dee2e6);
  border-radius: 4px;
}

/* Custom scrollbar para mejor UX */
.twitter-widget-container::-webkit-scrollbar-thumb {
  background: var(--color-border);
  border-radius: 4px;
}

.social-modal-body::-webkit-scrollbar-thumb:hover,
.social-widget-container::-webkit-scrollbar-thumb:hover {
  background: var(--color-text-secondary, #6c757d);
}

/* Custom scrollbar para mejor UX */
.twitter-widget-container::-webkit-scrollbar-thumb:hover {
  background: var(--color-text-secondary);
}

/* Dark mode scrollbar */
[data-theme="dark"] .social-modal-body::-webkit-scrollbar-track,
[data-theme="dark"] .social-widget-container::-webkit-scrollbar-track {
  background: var(--color-surface, #1a1a1a);
}

[data-theme="dark"] .social-modal-body::-webkit-scrollbar-thumb,
[data-theme="dark"] .social-widget-container::-webkit-scrollbar-thumb {
  background: var(--color-border, #333333);
}

[data-theme="dark"] .social-modal-body::-webkit-scrollbar-thumb:hover,
[data-theme="dark"] .social-widget-container::-webkit-scrollbar-thumb:hover {
  background: var(--color-text-secondary, #a0a0a0);
}

/* Animación suave al abrir el modal */
#twitterModal.fade .modal-dialog {
  transition: transform 0.3s ease-out;
}

#twitterModal.show .modal-dialog {
  transform: none;
}

/* Animación suave al abrir el modal */
#twitterModal.fade .modal-dialog {
  transition: transform 0.3s ease-out;
}

#twitterModal.show .modal-dialog {
  transform: none;
}

</style>

<script>
    // Lazy loading del widget de Twitter cuando se abre el modal
document.addEventListener("DOMContentLoaded", () => {
  const twitterModal = document.getElementById("twitterModal")

  if (twitterModal) {
    let widgetLoaded = false

    twitterModal.addEventListener("show.bs.modal", () => {
      if (!widgetLoaded) {
        // El widget se carga automáticamente con el atributo data-elfsight-app-lazy
        widgetLoaded = true

        // Observar cambios en el contenedor para controlar la altura
        const widgetContainer = twitterModal.querySelector(".social-widget-container")
        if (widgetContainer) {
          const observer = new MutationObserver((mutations) => {
            // Asegurar que el contenedor no se expanda más allá del límite
            const elfsightWidget = widgetContainer.querySelector('[class*="elfsight"]')
            if (elfsightWidget) {
              elfsightWidget.style.maxHeight = "600px"
              elfsightWidget.style.overflow = "auto"
            }
          })

          observer.observe(widgetContainer, {
            childList: true,
            subtree: true,
            attributes: true,
          })
        }
      }
    })
  }
})

</script>

