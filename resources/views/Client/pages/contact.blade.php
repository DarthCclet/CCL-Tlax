@extends('Client.layouts.client_layout')
@section('title', 'Inicio - CCLETLAX')

@section('content')
    <main role="main">
        <section class="page-header" aria-labelledby="contact-hero-title">
            <div class="container">
                <div class="page-header-content reveal-on-scroll">
                    <h1 id="contact-hero-title" class="page-title">Contáctenos</h1>
                    <p class="page-subtitle">Estamos aquí para ayudarle. Póngase en contacto con nosotros</p>
                </div>
            </div>
        </section>

        <section class="contact-section">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="map-container glass-card reveal-on-scroll">
                            <h2 class="map-title">Encuéntrenos</h2>
                            <div class="map-wrapper">
                                <iframe
                                    src="https://maps.google.com/maps?q=Centro%20de%20Conciliaci%C3%B3n%20Laboral%20del%20Estado%20de%20Tlaxcala&amp;t=&amp;z=17&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
                                    width="100%" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    title="Centro de Conciliación del Estado de Tlaxcala">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container" style="padding-top: 60px;">
                <div class="row g-4">
                    <h2 class="map-title">Nuestras extensiones</h2>
                    <div class="row g-4">
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Recepción</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2926">Ext. 2926</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">J. Administrativa</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2902">Ext. 2902</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Recursos Humanos</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2925">Ext. 2925</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Asuntos Juridicos</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2901">Ext. 2901</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Amparos y Exhortos</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2905">Ext. 2905</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Transparencia</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2906">Ext. 2906</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Notificadores</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2907">Ext. 2907</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">Orientador Interno</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2909 | 2921">Ext. 2909 | 2921</a><br>
                                </p>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="contact-info-card glass-card reveal-on-scroll">
                                <div class="contact-info-icon"><i class="bi bi-telephone"></i></div>
                                <h3 class="contact-info-title">TIC's</h3>
                                <p class="contact-info-text">
                                    <a href="tel:+2910 | 2918">Ext. 2910 | 2918</a><br>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-section-inline reveal-on-scroll">
                <div class="cta-content glass-card">
                    <h2 class="cta-title">¿Necesita contactarnos?</h2>
                    <p class="cta-subtitle">Puede enviarlo en el siguiente correo</p>
                    <button class="btn btn-primary btn-lg" onclick="showAppointmentModal()" 
                    href="mailto:jcgranded@gmail.com">
                        <span>Enviar correo</span>
                        <i class="bi bi-envelope"></i>
                    </button>
                </div>
            </div>
        </section>
    </main>
@endsection