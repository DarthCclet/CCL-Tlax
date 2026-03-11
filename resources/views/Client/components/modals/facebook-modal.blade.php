<div class="modal fade" id="modal-facebook" tabindex="-1" aria-labelledby="facebookModal" aria-hidden="true">
    <div class="modal-dialog modal-compacto modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="facebookModal">
                    <i class="bi bi-facebook me-2"></i>Facebook
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body p-0">
                <div class="fb-iframe-container py-4 px-3">
                    <iframe
                        id="fb-iframe"
                        data-src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fcentroconciliacionlaboraltlax%2F&tabs=timeline&height=350&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                </div>
            </div>

            <div class="modal-footer">
                <a href="https://www.facebook.com/centroconciliacionlaboraltlax/"
                   target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    <i class="bi bi-box-arrow-up-right me-2"></i>Abrir Facebook
                </a>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


<style>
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
#modal-facebook .modal-content {
  background-color: var(--color-bg);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  box-shadow: var(--shadow-xl);
  overflow: hidden;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

/* Encabezado */
#modal-facebook .modal-header {
  background-color: var(--color-surface);
  border-bottom: 1px solid var(--color-border);
  padding: 1rem 1.25rem;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

#modal-facebook .modal-title {
  color: var(--color-main);
  font-weight: 600;
  font-size: 1.15rem;
  transition: color 0.3s ease;
}

/* Botón de cerrar con soporte completo para modo oscuro */
#modal-facebook .btn-close {
  background-color: transparent;
  border: none;
  opacity: 0.7;
  transition: opacity 0.3s ease;
}

#modal-facebook .btn-close:hover {
  opacity: 1;
}

/* Modo oscuro - invertir el color del botón de cerrar */
[data-theme="dark"] #modal-facebook .btn-close {
  filter: invert(1) grayscale(100%) brightness(200%);
}

/* Contenedor del iframe responsive */
.fb-iframe-container {
  width: 100%;
  min-height: 350px;
  max-height: 500px;
  background-color: var(--color-surface);
  overflow: hidden;
  transition: background-color 0.3s ease;
}

.fb-iframe-container iframe {
  width: 100% !important;
  height: 350px !important;
  border: none;
  display: block;
}

/* Responsive iframe height */
@media (min-width: 576px) {
  .fb-iframe-container {
    min-height: 400px;
  }

  .fb-iframe-container iframe {
    height: 400px !important;
  }
}

/* Pie de página */
#modal-facebook .modal-footer {
  background-color: var(--color-surface);
  border-top: 1px solid var(--color-border);
  gap: 0.5rem;
  padding: 1rem 1.25rem;
  transition: background-color 0.3s ease, border-color 0.3s ease;
  flex-wrap: wrap; /* Permite que los botones se apilen en móviles */
}

/* Botones responsive en móviles */
@media (max-width: 575px) {
  #modal-facebook .modal-footer {
    flex-direction: column;
  }

  #modal-facebook .modal-footer .btn {
    width: 100%;
  }
}

/* Estilo de Botones */
#modal-facebook .btn-primary {
  background-color: var(--color-main);
  border-color: var(--color-main);
  color: #ffffff;
  font-weight: 500;
  transition: all 0.2s ease;
}

#modal-facebook .btn-primary:hover {
  background-color: color-mix(in srgb, var(--color-main) 85%, #000000);
  border-color: color-mix(in srgb, var(--color-main) 85%, #000000);
  transform: translateY(-1px);
}

#modal-facebook .btn-secondary {
  background-color: var(--color-raised);
  border-color: var(--color-border);
  color: var(--color-text-secondary);
  font-weight: 500;
  transition: all 0.2s ease;
}

#modal-facebook .btn-secondary:hover {
  background-color: var(--color-surface);
  border-color: var(--color-border);
  color: var(--color-text);
}

/* Mejora visual del ícono de Facebook */
#modal-facebook .bi-facebook {
  color: #1877f2; /* Color oficial de Facebook */
}

[data-theme="dark"] #modal-facebook .bi-facebook {
  color: #4a9eff; /* Versión más clara para modo oscuro */
}

</style>

<script>
    // Lazy loading del iframe de Facebook
document.addEventListener("DOMContentLoaded", () => {
  var facebookModal = document.getElementById("modal-facebook")
  var iframe = document.getElementById("fb-iframe")
  var iframeSrc = iframe.getAttribute("data-src")

  // Cargar iframe cuando se abre el modal
  facebookModal.addEventListener("shown.bs.modal", () => {
    if (iframe.getAttribute("src") !== iframeSrc) {
      iframe.setAttribute("src", iframeSrc)
    }
  })

  // Limpiar iframe cuando se cierra el modal para ahorrar recursos
  facebookModal.addEventListener("hidden.bs.modal", () => {
    iframe.setAttribute("src", "")
  })
})

</script>
