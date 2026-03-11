@extends('Client.layouts.client_layout')
@section('title', 'Conocénos - CCLETLAX')

@section('content')
    <main role="main">
        <section class="page-header" aria-labelledby="page-title">
            <div class="container">
                <div class="page-header-content reveal-on-scroll">
                    <h1 id="page-title" class="page-title">Acerca de Nosotros</h1>
                    <p class="page-subtitle">Conoce nuestra historia, misión y el equipo que hace posible nuestro éxito
                    </p>
                </div>
            </div>
        </section>

        <section class="intro-section" aria-labelledby="intro-title">
            <div class="container">
                <div class="row align-items-center g-5">
                    <div class="col-lg-6">
                        <div class="intro-content reveal-on-scroll">
                            <h2 id="intro-title" class="section-title">Quiénes somos</h2>
                            <p class="intro-text">El Centro de Conciliación Laboral del Estado de Tlaxcala es un
                                organismo público descentralizado con autonomía técnica, operativa, presupuestaria
                                y de gestión, creado conforme a la legislación vigente para implementar el nuevo modelo
                                de justicia laboral en la entidad.
                            </p>
                            <p class="intro-text">Nuestra razón de ser radica en ser la instancia prejudicial obligatoria
                                y principal vía de acceso a la justicia en la resolución de conflictos laborales
                                individuales. Buscamos erradicar los vicios procesales del sistema anterior, sustituyendo
                                el prolongado litigio por un mecanismo de solución ágil, eficaz y expedito.
                            </p>
                            <button class="btn btn-primary" onclick="showHistoryModal()">
                                <span>Saber más</span>
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="intro-image reveal-on-scroll">
                            <img src="{{ asset('resources/client/images/correcta.jpeg') }}"
                                alt="Equipo trabajando en oficina moderna" class="img-fluid rounded-4">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="mission-vision-section" aria-labelledby="mission-title">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <article class="mission-card glass-card reveal-on-scroll">
                            <div class="mission-icon">
                                <i class="bi bi-bullseye"></i>
                            </div>
                            <h2 id="mission-title" class="mission-title">Nuestra Misión</h2>
                            <p class="mission-text">Ofrecer el servicio público de conciliación laboral para la
                                resolución de los conflictos entre las y los trabajadores y patrones en asuntos del
                                orden local, procurando el equilibrio entre los factores de la producción y ofreciendo a
                                éstos una instancia eficaz y expedita para ello.</p>
                        </article>
                    </div>
                    <div class="col-lg-12">
                        <article class="mission-card glass-card reveal-on-scroll">
                            <div class="mission-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <h2 class="mission-title">Nuestra Visión</h2>
                            <p class="mission-text">Contar con un servicio profesional que incorpore la perspectiva de
                                género, el enfoque de derechos humanos, así como los mecanismos necesarios de gestión,
                                promoción y compensación orientados a la jerarquización del empleo y la carrera pública,
                                basado en el mérito, el logro de resultados y en los valores de: vocación de servicio,
                                efectividad, transparencia, eficiencia, cuidado de los recursos, orientación a la
                                ciudadanía, calidad en el servicio, probidad, rendición de cuentas, flexibilidad, mérito
                                e idoneidad.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="values-section" aria-labelledby="values-title">
            <div class="container">
                <div class="section-header reveal-on-scroll">
                    <h2 id="values-title" class="section-title">Nuestros Valores</h2>
                    <p class="section-subtitle">Los principios que guían cada una de nuestras acciones</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('excellence')">
                            <div class="value-icon">
                                <i class="bi bi-star"></i>
                            </div>
                            <h3 class="value-title">Excelencia</h3>
                            <p class="value-description">Compromiso inquebrantable con la calidad superior en todo lo
                                que hacemos.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('integrity')">
                            <div class="value-icon">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h3 class="value-title">Integridad</h3>
                            <p class="value-description">Actuamos con honestidad, transparencia y ética en todas
                                nuestras relaciones.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('innovation')">
                            <div class="value-icon">
                                <i class="bi bi-lightbulb"></i>
                            </div>
                            <h3 class="value-title">Innovación</h3>
                            <p class="value-description">Buscamos constantemente nuevas formas de mejorar y crear valor.
                            </p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('collaboration')">
                            <div class="value-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h3 class="value-title">Colaboración</h3>
                            <p class="value-description">Trabajamos en equipo para alcanzar objetivos comunes y
                                compartidos.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('responsibility')">
                            <div class="value-icon">
                                <i class="bi bi-hand-thumbs-up"></i>
                            </div>
                            <h3 class="value-title">Responsabilidad</h3>
                            <p class="value-description">Asumimos nuestros compromisos con seriedad y dedicación.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('respect')">
                            <div class="value-icon">
                                <i class="bi bi-heart"></i>
                            </div>
                            <h3 class="value-title">Respeto</h3>
                            <p class="value-description">Valoramos la diversidad y tratamos a todos con dignidad.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('sustainability')">
                            <div class="value-icon">
                                <i class="bi bi-tree"></i>
                            </div>
                            <h3 class="value-title">Sostenibilidad</h3>
                            <p class="value-description">Comprometidos con el desarrollo sostenible y el cuidado
                                ambiental.</p>
                        </article>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <article class="value-card glass-card reveal-on-scroll" onclick="showValueDetail('passion')">
                            <div class="value-icon">
                                <i class="bi bi-fire"></i>
                            </div>
                            <h3 class="value-title">Pasión</h3>
                            <p class="value-description">Amamos lo que hacemos y lo reflejamos en cada proyecto.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!--Seccion de organigrama-->
<section class="team-section" aria-labelledby="team-title">
    <div class="team-video-background">
        <video autoplay muted loop playsinline preload="metadata" aria-hidden="true">
            <source src="{{ asset('resources/client/vids/vid.mp4') }}" type="video/mp4">
            <span class="team-video-sr-only">Video decorativo de fondo</span>
        </video>
    </div>

    <div class="team-video-overlay"></div>
    <div class="team-video-pattern"></div>

    <div class="container">
        <div class="section-header reveal-on-scroll">
            <h2 id="team-title" class="section-title">Nuestro Equipo</h2>
            <p class="section-subtitle">Profesionales dedicados que hacen posible nuestro éxito</p>
        </div>

        <!-- Carrusel de equipo -->
        <div id="teamCarousel" class="carousel slide team-carousel" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <div class="row justify-content-center g-4">
                        <!-- Card 1 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="director_general">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Director.jpg') }}" alt="Lic. José Badillo Montiel" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. José Badillo Montiel</h3>
                                    <p class="team-role">Director General</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="subdirector_conciliacion">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Subdirector.jpg') }}" alt="Lic. Edgar Portillo Sánchez" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. Edgar Portillo Sánchez</h3>
                                    <p class="team-role">Subdirector de Conciliación</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="jefa_administrativa">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Oficina_admin.jpg') }}" alt="C.P. Virginia Hernandez Ramirez" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">C.P. Virginia Hernandez Ramirez</h3>
                                    <p class="team-role">Jefa de Oficina Administrativa</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 4 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="subdirector_juridico">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Subdirector_Aj.jpg') }}" alt="Lic. Gustavo Molina Tobón" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. Gustavo Molina Tobón</h3>
                                    <p class="team-role">Subdirector de Asuntos Jurídicos</p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <div class="row justify-content-center g-4">
                        <!-- Card 5 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="conciliadora_1">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Maestra.jpg') }}" alt="Mtra. Angelica Sánchez Cortés" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Mtra. Angelica Sánchez Cortés</h3>
                                    <p class="team-role">Conciliadora Número 1</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 6 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="conciliadora_2">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Con2.jpg') }}" alt="Lic. Janet Pantoja Cerón" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. Janet Pantoja Cerón</h3>
                                    <p class="team-role">Conciliadora Número 2</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 7 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="conciliador_3">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Con3.jpg') }}" alt="Lic. Juan Carlos Romero Pérez" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. Juan Carlos Romero Pérez</h3>
                                    <p class="team-role">Conciliador Número 3</p>
                                </div>
                            </article>
                        </div>

                        <!-- Card 8 -->
                        <div class="col-lg-3 col-md-6">
                            <article class="team-card" data-member="conciliador_4">
                                <div class="team-image">
                                    <img src="{{ asset('resources/client/images/usuarios-ccltlax/Con4.jpg') }}" alt="Lic. Guillermo Temoltzi Hernandez" class="img-fluid">
                                </div>
                                <div class="team-info">
                                    <h3 class="team-name">Lic. Guillermo Temoltzi Hernandez</h3>
                                    <p class="team-role">Conciliador Número 4</p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Controles de navegación -->
            <button class="carousel-control-prev" type="button" data-bs-target="#teamCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#teamCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Siguiente</span>
            </button>

            <!-- Indicadores -->
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#teamCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            </div>
        </div>
    </div>
</section>

<!-- Modal de los empleados -->
<div class="modal fade" id="teamModal" tabindex="-1" aria-labelledby="teamModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0 py-3">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row align-items-start">
                    <!-- Left Column: Photo and Role -->
                    <div class="col-md-5 text-center">
                        <div class="member-photo-container mb-3">
                            <img class="member-img" src="/placeholder.svg" alt="">
                        </div>
                        <p id="memberRole" class="member-role-text"></p>
                    </div>

                    <!-- Right Column: Name and Contact Info -->
                    <div class="col-md-7">
                        <h2 id="memberName" class="member-name-title mb-4"></h2>

                        <!-- Email -->
                        <div class="contact-row mb-3">
                            <div class="contact-icon-circle email-icon">
                               <i class="bi bi-envelope-fill"></i>
                            </div>
                            <span id="memberEmail" class="contact-text"></span>
                        </div>

                        <!-- Extension -->
                        <div class="contact-row">
                            <div class="contact-icon-circle phone-icon">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <span id="memberExtension" class="contact-text"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



        <section class="cta-section" aria-labelledby="cta-title">
            <div class="container">
                <div class="cta-content glass-card reveal-on-scroll">
                    <h2 id="cta-title" class="cta-title">Buzón de quejas y sugerencias</h2>
                    <p class="cta-subtitle">Su voz impulsa nuestra mejora continua.
                        Deposite aquí sus quejas y sugerencias.</p>
                    <div class="cta-actions">
                        <button class="btn btn-primary btn-lg" onclick="showCareersModal()">
                            <span>¿Cómo hacer una sugerencia?</span>
                            <i class="bi bi-briefcase"></i>
                        </button>

                        <a href="mailto:sugerencia@ccltlax.gob.mx" class="btn btn-secondary btn-lg">
                            <span>Enviar correo electrónico</span>
                            <i class="bi bi-info-circle"></i>
                        </a>

                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection

@push('scripts')
    <script>
    (function () {
            'use strict';

            const videoBackground = document.querySelector('.team-video-background video');

            if (!videoBackground) return;

            const observerOptions = {
                root: null,
                rootMargin: '50px',
                threshold: 0.1
            };

            const videoObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        if (videoBackground.paused) {
                            videoBackground.play().catch(err => {
                                console.log('Video autoplay prevented:', err);
                            });
                        }
                    } else {
                        if (!videoBackground.paused) {
                            videoBackground.pause();
                        }
                    }
                });
            }, observerOptions);

            videoObserver.observe(videoBackground);

            videoBackground.addEventListener('error', function () {
                console.warn('Error al cargar el video de fondo');
                const videoContainer = this.closest('.team-video-background');
                if (videoContainer) {
                    videoContainer.style.display = 'none';
                }
            });

            if (window.innerWidth <= 768) {
                videoBackground.playbackRate = 0.75;
            }

            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    if (!videoBackground.paused) {
                        videoBackground.pause();
                    }
                } else {
                    const section = videoBackground.closest('.team-section');
                    const rect = section.getBoundingClientRect();
                    const isVisible = rect.top < window.innerHeight && rect.bottom > 0;

                    if (isVisible && videoBackground.paused) {
                        videoBackground.play().catch(err => {
                            console.log('Video play prevented:', err);
                        });
                    }
                }
            });

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                videoBackground.pause();
                videoBackground.style.display = 'none';
            }

        })();

  const teamMembers = {
    director_general: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Director.jpg') }}",
      name: "Lic. José Badillo Montiel",
      role: "Director General",
      email: "contacto@ccltlax.gob.mx",
      extension: "2901",
    },
    subdirector_conciliacion: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Subdirector.jpg') }}",
      name: "Lic. Edgar Portillo Sánchez",
      role: "Subdirector de Conciliación",
      email: "enlace@ccltlax.gob.mx",
      extension: "2913",
    },
    jefa_administrativa: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Oficina_admin.jpg') }}",
      name: "C.P. Virginia Hernandez Ramirez",
      role: "Jefa de Oficina Administrativa",
      email: "ccltalx@gmail.com",
      extension: "2902",
    },
    subdirector_juridico: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Subdirector_Aj.jpg') }}",
      name: "Lic. Gustavo Molina Tobón",
      role: "Subdirector de Asuntos Jurídicos",
      email: "centroconciliacionlaboral@ccltlax.gob.mx",
      extension: "2905",
    },
    conciliadora_1: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Maestra.jpg') }}",
      name: "Mtra. Angelica Sánchez Cortés",
      role: "Conciliadora Número 1",
      email: "contacto@ccltlax.gob.mx",
      extension: "2915",
    },
    conciliadora_2: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Con2.jpg') }}",
      name: "Lic. Janet Pantoja Cerón",
      role: "Conciliadora Número 2",
      email: "contacto@ccltlax.gob.mx",
      extension: "2914",
    },
    conciliador_3: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Con3.jpg') }}",
      name: "Lic. Juan Carlos Romero Pérez",
      role: "Conciliador Número 3",
      email: "contacto@ccltlax.gob.mx",
      extension: "2916",
    },
    conciliador_4: {
      img: "{{ asset('resources/client/images/usuarios-ccltlax/Con4.jpg') }}",
      name: "Lic. Guillermo Temoltzi Hernandez",
      role: "Conciliador Número 4",
      email: "contacto@ccltlax.gob.mx",
      extension: "2917",
    },
  }

  document.addEventListener("DOMContentLoaded", () => {
    // Inicializar el carrusel manualmente para asegurar que funcione
    const teamCarouselElement = document.getElementById("teamCarousel")
    if (teamCarouselElement && bootstrap) {
      const teamCarousel = new bootstrap.Carousel(teamCarouselElement, {
        interval: 5000,
        wrap: true,
        keyboard: true,
        pause: "hover",
      })
    }

    // Configurar los eventos de clic en las tarjetas del equipo
    const teamCards = document.querySelectorAll(".team-card")

    teamCards.forEach((card) => {
      card.addEventListener("click", function (e) {
        // Prevenir que el clic en la tarjeta active el carrusel
        e.stopPropagation()

        const memberId = this.getAttribute("data-member")
        const member = teamMembers[memberId]

        if (member) {
          // Actualizar el contenido del modal
          document.getElementById("memberName").textContent = member.name
          document.getElementById("memberRole").textContent = member.role
          document.getElementById("memberEmail").textContent = member.email
          document.getElementById("memberExtension").textContent = member.extension

          const imgEl = document.querySelector(".member-img")
          if (imgEl) {
            imgEl.src = member.img
            imgEl.alt = member.name
          }

          // Mostrar el modal usando Bootstrap
          const modalElement = document.getElementById("teamModal")
          if (modalElement) {
            const modal = new bootstrap.Modal(modalElement)
            modal.show()
          }
        }
      })
    })
  })


    </script>
@endpush

@push('styles')
    <style>
        /* ---- Estilos para el Carrusel del Equipo ---- */

/* Carrusel del equipo */
.team-carousel {
  padding: 2rem 0;
  position: relative;
}

.team-carousel .carousel-inner {
  padding: 2rem 0;
  min-height: 450px;
}

.team-carousel .carousel-item {
  height: auto;
  min-height: 400px;
  transition: transform 0.6s ease-in-out;
}

/* Asegurar que los items del carrusel se muestren correctamente */
.team-carousel .carousel-item {
  display: none;
  position: relative;
  width: 100%;
}

.team-carousel .carousel-item.active,
.team-carousel .carousel-item-next,
.team-carousel .carousel-item-prev {
  display: block;
}

/* Controles de navegación personalizados */
.team-carousel .carousel-control-prev,
.team-carousel .carousel-control-next {
  width: 50px;
  height: 50px;
  background: var(--color-accent-turquoise); /* Color turquesa */
  border-radius: 50%;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 1;
  cursor: pointer;
  backdrop-filter: blur(10px); /* Efecto vidrio */
  opacity: 0.9;
  transition: all 0.3s ease;
  border: 2px solid rgba(255, 255, 255, 0.3); /* Borde sutil */
}

.team-carousel .carousel-control-prev {
  left: -25px; /* Ligeramente afuera en escritorio */
}

.team-carousel .carousel-control-next {
  right: -25px; /* Ligeramente afuera en escritorio */
}

.team-carousel .carousel-control-prev:hover,
.team-carousel .carousel-control-next:hover {
  opacity: 1;
  transform: translateY(-50%) scale(1.1); /* Efecto hover */
}

.team-carousel .carousel-control-prev-icon,
.team-carousel .carousel-control-next-icon {
  width: 24px; /* Tamaño del icono de flecha */
  height: 24px;
}

/* Indicadores personalizados (puntos) */
.team-carousel .carousel-indicators {
  margin-bottom: -2rem; /* Posiciona los puntos abajo */
  position: relative; /* Para que el z-index funcione */
}

.team-carousel .carousel-indicators [data-bs-target] {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background-color: var(--color-accent-turquoise); /* Terracota semitransparente */
  border: 2px solid var(--color-accent-turquoise);
  transition: all 0.3s ease;
  margin: 0 5px; /* Espacio entre puntos */
}

.team-carousel .carousel-indicators .active {
  background-color: var(--color-accent-turquoise); /* Terracota sólido */
  transform: scale(1); /* Resalta el punto activo */
  border-color: var(---color-accent-turquoise);
}

/* Ajustes para las tarjetas dentro del carrusel */
.team-carousel .team-card {
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  height: 100%; /* Asegura altura consistente */
}

.team-carousel .team-card:hover {
  transform: translateY(-10px); /* Efecto hover */
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

/* Responsive */
@media (max-width: 992px) {
  .team-carousel .carousel-control-prev {
    left: 10px; /* Flechas adentro en tablets */
  }
  .team-carousel .carousel-control-next {
    right: 10px; /* Flechas adentro en tablets */
  }
}

@media (max-width: 768px) {
  .team-carousel .carousel-inner {
    min-height: 350px; /* Altura menor en móvil */
  }
  .team-carousel .carousel-item {
    min-height: 300px;
  }
  .team-carousel .carousel-control-prev,
  .team-carousel .carousel-control-next {
    width: 40px; /* Flechas más pequeñas */
    height: 40px;
  }
  .team-carousel .carousel-control-prev-icon,
  .team-carousel .carousel-control-next-icon {
    width: 20px;
    height: 20px;
  }
}

@media (max-width: 576px) {
  .team-carousel .carousel-indicators {
    margin-bottom: -1rem; /* Indicadores un poco más arriba */
  }
  .team-carousel .carousel-control-prev {
    left: 5px; /* Flechas más pegadas al borde */
  }
  .team-carousel .carousel-control-next {
    right: 5px;
  }
}

/* Modal con soporte para modo oscuro usando variables CSS */
#teamModal .modal-content {
  border-radius: 12px;
  border: none;
  background-color: var(--color-raised);
  box-shadow: var(--shadow-lg);
}

#teamModal .modal-header {
  padding: 1rem 1.5rem 0;
  background-color: var(--color-raised);
  border-bottom: none;
}

#teamModal .modal-body {
  padding: 2rem 2.5rem 3rem;
  background-color: var(--color-raised);
}

/* Member Photo */
.member-photo-container {
  width: 180px;
  height: 180px;
  margin: 0 auto;
  border-radius: 50%;
  border: 4px solid var(--color-main);
  overflow: hidden;
  padding: 4px;
  background: var(--color-raised);
}

.member-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

/* Role Text con color adaptable al tema */
.member-role-text {
  font-size: 0.95rem;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 1px;
  color: var(--color-text);
  margin-top: 1rem;
}

/* Member Name con color adaptable al tema */
.member-name-title {
  font-size: 1.50rem;
  font-weight: 700;
  color: var(--color-text);
  margin-bottom: 1.5rem;
  line-height: 1.2;
}

/* Contact Row */
.contact-row {
  display: flex;
  align-items: center;
  gap: 1rem;
}

/* Contact Icon Circles */
.contact-icon-circle {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* Usando variable de acento turquesa para el ícono de email */
.email-icon {
  background-color: var(--color-accent-turquoise);
  color: white;
}

.phone-icon {
  background-color: #1e293b;
  color: white;
}

/* Modo oscuro para el ícono de teléfono */
[data-theme="dark"] .phone-icon {
  background-color: #0f172a;
}

/* Contact Text con color adaptable al tema */
.contact-text {
  font-size: 1rem;
  color: var(--color-text);
  font-weight: 500;
}

/* Botón de cerrar del modal adaptable al tema */
#teamModal .btn-close {
  filter: var(--bs-btn-close-filter, none);
}

[data-theme="dark"] #teamModal .btn-close {
  filter: invert(1) grayscale(100%) brightness(200%);
}

/* Responsive adjustments for modal */
@media (max-width: 768px) {
  #teamModal .modal-body {
    padding: 1.5rem;
  }

  .member-photo-container {
    width: 150px;
    height: 150px;
  }

  .member-name-title {
    font-size: 1.5rem;
    text-align: center;
    margin-top: 1rem;
  }

  .contact-row {
    justify-content: center;
  }

  #teamModal .col-md-5,
  #teamModal .col-md-7 {
    text-align: center;
  }
}

    </style>
@endpush

