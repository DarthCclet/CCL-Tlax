@extends('Client.layouts.client_layout')

@section('title', 'Inicio - CCLETLAX')

@push('styles')
  <link rel="stylesheet" href="{{ asset('resources/client/css/index.css') }}">
@endpush



@section('content')
  <main role="main">
    <section class="hero-section" aria-labelledby="hero-title">
      <div class="hero-bg-image"></div>
      <div class="hero-pattern-overlay"></div>
      <div class="hero-parallax-bg"></div>
      <div class="hero-parallax-mid"></div>
      <div class="container">
        <div class="hero-content reveal-on-scroll">
          <h1 id="hero-title" class="hero-title">Transformando el Futuro Institucional</h1>
          <p class="hero-subtitle">Inmediación, inmediatez, continuidad, celeridad, veracidad, concentración,
            economía y sencillez procesal a tu servicio.</p>
          <div class="hero-actions">
            <button class="btn btn-primary btn-lg" onclick="showContactModal()">
              <span>Contactar ahora</span>
              <i class="bi bi-arrow-right"></i>
            </button>
            <button class="btn btn-secondary btn-lg" onclick="scrollToSection('services-preview')">
              <span>Explorar servicios</span>
              <i class="bi bi-chevron-down"></i>
            </button>
          </div>
        </div>
      </div>
    </section>
    <section class="cultural-carousel-section" aria-labelledby="carousel-title">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <h2 id="carousel-title" class="section-title">Nuestras Instalaciones</h2>
          <p class="section-subtitle">Con la mejor calidad y accesibilidad</p>
        </div>
        <div id="culturalCarousel" class="carousel slide reveal-on-scroll" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#culturalCarousel" data-bs-slide-to="0" class="active"
              aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#culturalCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#culturalCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#culturalCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
          </div>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="{{ asset('resources/client/images/cclt1.JPG') }}" class="d-block w-100" alt="Arquitectura Maya"
                loading="lazy">
              <div class="carousel-caption">
                <h3>Nuestro enfoque</h3>
                <p>Diálogo y acuerdo, la mejor solución </p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="{{ asset('resources/client/images/cclt4.JPG') }}" class="d-block w-100" alt="Patrones Aztecas"
                loading="lazy">
              <div class="carousel-caption">
                <h3>Nuestra meta</h3>
                <p>Conciliación eficaz para Tlaxcala</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="{{ asset('resources/client/images/ccltb.jpeg') }}" class="d-block w-100" alt="Teotihuacán"
                loading="lazy">
              <div class="carousel-caption">
                <h3>Compromiso</h3>
                <p>Justicia laboral pronta e imparcial</p>
              </div>
            </div>
            <div class="carousel-item">
              <img src="{{ asset('resources/client/images/ccltb2.jpeg') }}" class="d-block w-100"
                alt="Textiles Tradicionales" loading="lazy">
              <div class="carousel-caption">
                <h3>Resultado</h3>
                <p>Equilibrio en las relaciones de trabajo</p>
              </div>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#culturalCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#culturalCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
          </button>
        </div>
      </div>
    </section>

    <section id="services-preview" class="services-preview-section" aria-labelledby="services-title">
      <div class="container">
        <div class="section-header reveal-on-scroll">
          <h2 id="services-title" class="section-title">Nuestros servicios</h2>
          <p class="section-subtitle">El Centro de Conciliación Laboral del Estado de Tlaxcala Es un organismo
            público descentralizado, que privilegia la justicia alternativa para conciliar conflictos
            laborales, erradicando vicios procesales para avanzar hacia un sistema oral con juicios ágiles y
            modernos, y ser un referente nacional de justicia y democracia, bajo los principios de
            inmediación, inmediatez, continuidad, celeridad, veracidad, concentración, economía y sencillez
            procesal.</p>
        </div>
        <div class="row g-4">
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-building-check"></i>
              </div>
              <h3 class="service-title">Nosotros</h3>
              <p class="service-description">Existimos para ofrecerte una solución eficaz y rápida a los
                conflictos laborales, garantizando un proceso justo y equilibrado entre trabajadores y
                patrones.
              </p>
              <a href="{{{ route('client.aboutUs') }}}">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <!--Solicitudes, falta colocar link-->
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-journal-text"></i>
              </div>
              <h3 class="service-title">Solicitudes</h3>
              <p class="service-description">Asesoramiento experto para optimizar procesos y
                alcanzar conciliaciones con las mejores metodologías legales.
              </p>
              <a href="https://conciliacion.ccletlx.org.mx/">
              <button class="btn btn-ghost" >
                <span>Más Información</span>
                <i class="bi bi-arrow-right"></i>
              </button>
              </a>
            </article>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-diagram-3"></i>
              </div>
              <h3 class="service-title">Organigrama</h3>
              <p class="service-description">
                Visualiza la jerarquía del Centro, desde la Dirección General hasta las distintas áreas
                operativas, para identificar a los responsables y comprender cómo estamos organizados.
              </p>
              <a data-bs-toggle="modal" data-bs-target="#Organigrama">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <div class="modal fade" id="Organigrama" tabindex="-1" aria-labelledby="LabelCalendario" aria-hidden="true">
            <div class="modal-dialog modal-compacto modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="LabelCalendario">
                    <i class="fas fa-calendar-alt"></i>
                    Organigrama CCLETLAX
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                  <div class="pdf-viewer-wrapper">
                    <div class="pdf-content-wrapper">
                      <iframe src="resources/client/document/Organigrama_ccltlax.pdf" title="Organigrama CCLETLAX"
                        loading="lazy">
                      </iframe>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cerrar
                  </button>
                  <a href="resources/client/document/Organigrama_ccltlax.pdf" class="btn btn-primary" target="_blank"
                    download>
                    <i class="fas fa-download"></i> Descargar
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi-calendar-event-fill"></i>
              </div>
              <h3 class="service-title">Calendario</h3>
              <p class="service-description">
                Aquí encontrarás los días inhábiles, periodos vacacionales y fechas importantes del Centro
                para asegurar que recibas atención de manera oportuna.
              </p>
              <a data-bs-toggle="modal" data-bs-target="#Calendario">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <div class="modal fade" id="Calendario" tabindex="-1" aria-labelledby="LabelCalendario" aria-hidden="true">
            <div class="modal-dialog modal-compacto modal-dialog-centered">
              <div class="modal-content">
                <div class="modal-header">
                  <h5 class="modal-title" id="LabelCalendario">
                    <i class="fas fa-calendar-alt"></i>
                    Calendario 2025
                  </h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                  <div class="pdf-viewer-wrapper">
                    <div class="pdf-content-wrapper">
                      <iframe src="resources/client/document/Calendario-2025.pdf" title="Calendario 2025" loading="lazy">
                      </iframe>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Cerrar
                  </button>
                  <a href="resources/client/document/Calendario-2025.pdf" class="btn btn-primary" target="_blank"
                    download>
                    <i class="fas fa-download"></i> Descargar
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-chat-square-dots"></i>
              </div>
              <h3 class="service-title">Asesoría</h3>
              <p class="service-description">
                Brindamos asesoría jurídica gratuita para orientarte en casos como despidos injustificados,
                renuncias o reparto de utilidades, guiándote en cada paso del proceso conciliatorio.
              </p>
              <a href="{{{ route('client.advice') }}}">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-compass"></i>
              </div>
              <h3 class="service-title">Orientación</h3>
              <p class="service-description">
                Ofrecemos orientación especializada a sindicatos y empleadores sobre asuntos laborales y
                la gestión de convenios colectivos, especificando los requisitos documentales para cada
                grupo.
              </p>
              <a href="{{{ route('client.orientation') }}}">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi bi-people"></i>
              </div>
              <h3 class="service-title">Convenios</h3>
              <p class="service-description">
                Facilitamos la celebración de acuerdos voluntarios entre trabajadores y empleadores para
                finalizar la relación laboral de manera formal, detallando los requisitos necesarios para
                ambas partes.
              </p>
              <a href="{{{ route('client.agreements') }}}">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
          <div class="col-lg-4 col-md-6">
            <article class="service-card glass-card reveal-on-scroll">
              <div class="service-icon">
                <i class="bi-people-fill"></i>
              </div>
              <h3 class="service-title">Junta de Gobierno</h3>
              <p class="service-description">
                Te informamos sobre la estructura y función de nuestro órgano de gobierno, explicando
                quiénes
                son los integrantes clave responsables de establecer las políticas y prioridades del Centro.
              </p>
              <a href="{{{ route('client.board') }}}">
                <button class="btn btn-ghost">
                  <span>Más Información</span>
                  <i class="bi bi-arrow-right"></i>
                </button>
              </a>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section" aria-labelledby="cta-title">
      <div class="container">
        <div class="cta-content glass-card reveal-on-scroll">
          <h2 id="cta-title" class="cta-title">¿Necesitas más información?</h2>
          <p class="cta-subtitle">Contáctenos hoy y descubra cómo podemos ayudarle en su situación laboral
            específica
          </p>
          <div class="cta-actions">
            <a href="mailto:contacto@ccltlax.gob.mx" class="btn btn-primary btn-lg">
              <span>Contactar ahora</span>
              <i class="bi bi-envelope"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <div class="container">
      <div class="row g-4">
        <div class="col-lg-12">
          <div class="map-container glass-card reveal-on-scroll">
            <h2 class="map-title">Encuéntrenos</h2>
            <div class="map-wrapper">
              <iframe
                src="https://maps.google.com/maps?q=Centro%20de%20Conciliaci%C3%B3n%20Laboral%20del%20Estado%20de%20Tlaxcala&amp;t=&amp;z=17&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                width="100%" height="450" style="border:0;" allowfullscreen loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" title="Centro de Conciliación del Estado de Tlaxcala">
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    window.routes = {
        contact: "{{ route('client.contact') }}"
    };
  </script>
@endsection