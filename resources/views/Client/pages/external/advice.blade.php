@extends('Client.layouts.client_layout')

@section('title', 'Asesorias - CCLETLAX')

@push('styles')
    <style>
        html,
        body {
            overflow-x: hidden;
        }

        [data-theme="dark"] ::-webkit-scrollbar-track {
            background: var(--color-surface);
        }

        [data-theme="dark"] ::-webkit-scrollbar-thumb {
            background: var(--color-text-secondary);
        }

        [data-theme="dark"] ::-webkit-scrollbar-thumb:hover {
            background: var(--color-text);
        }
    </style>
@endpush

@section('content')
    <header class="page-header">
        <div class="page-header-content container">
            <h1 class="page-title">Asesorías</h1>
            <p class="page-subtitle">Orientación jurídica y pláticas conciliadoras para la defensa de tus derechos
                laborales.</p>
        </div>
    </header>

    <main class="intro-section container">
        <div class="row justify-content-center">
            <div class="col-12 mb-4 reveal-on-scroll">
                <div class="mission-card glass-card">
                    <div class="mission-icon">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h2 class="mission-title">Asesoría Jurídica y Pláticas Conciliadoras</h2>
                    <p class="mission-text">
                        Asesoramos a las y los trabajadores, sus beneficiarios y a los sindicatos, siempre que lo soliciten,
                        para orientarlos en el ejercicio de sus derechos laborales, enviando en su caso, citatorio a la
                        parte patronal para que comparezca.
                    </p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6 d-flex reveal-on-scroll">
                <div class="service-detail-card glass-card w-100">
                    <div class="service-detail-icon">
                        <i class="bi bi-briefcase-fill"></i>
                    </div>
                    <h3 class="service-detail-title">Casos de Aplicación</h3>
                    <p class="service-detail-description">
                        Nuestra asesoría cubre una amplia gama de situaciones laborales, incluyendo:
                    </p>
                    <div class="service-features">
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Despidos injustificados.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Declaración de beneficiarios.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Renuncia voluntaria.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Reparto de utilidades (PTU).</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Conflictos laborales diversos.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex reveal-on-scroll">
                <div class="service-detail-card glass-card w-100">
                    <div class="service-detail-icon">
                        <i class="bi bi-card-checklist"></i>
                    </div>
                    <h3 class="service-detail-title">Requisitos y Procedimiento</h3>
                    <p class="service-detail-description">
                        Sigue estos sencillos pasos para iniciar tu proceso de conciliación con nosotros.
                    </p>
                    <div class="accordion" id="accordionRequisitos">
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne">
                                    Paso 1: Levantar Solicitud
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#accordionRequisitos">
                                <div class="accordion-body">
                                    Presentar la solicitud de conciliación en el Centro de manera presencial o en línea a
                                    través de su página oficial.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo">
                                    Paso 2: Ratificación (si es en línea)
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionRequisitos">
                                <div class="accordion-body">
                                    Si la solicitud fue en línea, es necesario acudir personalmente al Centro para
                                    ratificarla.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree">
                                    Paso 3: Documentación
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#accordionRequisitos">
                                <div class="accordion-body">
                                    Presentar Identificación Oficial (INE) y CURP.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour">
                                    Paso 4: Recepción de Cita
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse"
                                data-bs-parent="#accordionRequisitos">
                                <div class="accordion-body">
                                    Firmar la solicitud y recibir la notificación con la fecha y hora de la audiencia de
                                    conciliación.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <br>
@endsection