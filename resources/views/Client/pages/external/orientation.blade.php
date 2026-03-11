@extends('Client.layouts.client_layout')

@section('title', 'Junta de Gobierno - CCLETLAX')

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
            <h1 class="page-title">Orientación</h1>
            <p class="page-subtitle">Brindamos orientación especializada en asuntos laborales y convenios colectivos.</p>
        </div>
    </header>

    <main class="intro-section container">
        <div class="row justify-content-center">
            <div class="col-12 mb-5 reveal-on-scroll">
                <div class="mission-card glass-card">
                    <div class="mission-icon">
                        <i class="bi bi-compass-fill"></i>
                    </div>
                    <h2 class="mission-title">Orientación en Asuntos Laborales y Convenios Colectivos</h2>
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
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3 class="service-detail-title">Requisitos del Sindicato</h3>
                    <p class="service-detail-description">
                        Para la orientación y gestión de convenios, los representantes sindicales deben presentar:
                    </p>
                    <div class="service-features">
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Identificación Oficial del representante legal.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Constancia de legitimación.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Constancia de Representatividad.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Toma de Nota.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 d-flex reveal-on-scroll">
                <div class="service-detail-card glass-card w-100">
                    <div class="service-detail-icon">
                        <i class="bi bi-building-fill-gear"></i>
                    </div>
                    <h3 class="service-detail-title">Requisitos del Empleador</h3>
                    <p class="service-detail-description">
                        La parte empleadora o su representante legal deberá presentar lo siguiente:
                    </p>
                    <div class="service-features">
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Identificación oficial del representante.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Original o copia certificada de poder notarial.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Copia de cheque o transferencia (si aplica).</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Desglose de los conceptos a pagar.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <br>
@endsection