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
            <h1 class="page-title">Junta de Gobierno</h1>
            <p class="page-subtitle">Conoce la estructura y función del órgano de gobierno del Centro.</p>
        </div>
    </header>

    <main class="intro-section container">
        <div class="row g-4 g-lg-5 align-items-stretch">

            <div class="col-lg-5 d-flex reveal-on-scroll">
                <div class="mission-card glass-card w-100">
                    <div class="mission-icon">
                        <i class="bi bi-diagram-3-fill"></i>
                    </div>
                    <h2 class="mission-title">Función Principal</h2>
                    <p class="mission-text text-justify">
                        Establecer las políticas generales y definir las prioridades a las que deberá sujetarse el Centro,
                        relativas a la prestación de los servicios públicos que le corresponden en los términos de la
                        presente Ley, sobre productividad, finanzas, investigación, desarrollo tecnológico y administración
                        general.
                    </p>
                </div>
            </div>

            <div class="col-lg-7 d-flex reveal-on-scroll">
                <div class="service-detail-card glass-card w-100">
                    <div class="service-detail-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h3 class="service-detail-title">Integrantes</h3>
                    <p class="service-detail-description">
                        La Junta de Gobierno está conformada por los siguientes miembros:
                    </p>
                    <div class="service-features">
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>La persona titular de la Secretaría de Gobierno, quien la presidirá.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>La persona titular de la Secretaría de Planeación y Finanzas.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>La persona titular del Centro Estatal de Justicia Alternativa.</span>
                        </div>
                        <div class="feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>El Presidente de la Comisión Estatal de Derechos Humanos.</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>
    <br>
@endsection