<footer class="footer" role="contentinfo">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-section">
                    <h3 class="footer-title">Centro de Conciliación Laboral del Estado de Tlaxcala</h3>
                    <div class="col-md-12">
                        <ul class="footer-contact" style="padding-left: 0px;">
                            <li>
                                <i class="bi bi-geo-alt"></i>
                                <span> Calle Xochiquetzalli No. 02
                                    San Gabriel Cuauhtla
                                    Esq. con Carretera Federal Ocotlán
                                    Tlaxcala, Tlax. C.P. 90117.</span>
                            </li>
                            <li>
                                <i class="bi bi-telephone"></i>
                                <a href="tel:+522464671621">246-467-1621</a> | <a
                                    href="tel:+522464671700">246-467-1700</a>
                            </li>
                            <li>
                                <i class="bi bi-envelope"></i>
                                <a href="mailto:contacto@ccltlax.gob.mx">contacto@ccltlax.gob.mx</a>
                            </li>
                        </ul>
                    </div>
                    <div class="social-links">
                        <a href="https://www.facebook.com/centroconciliacionlaboraltlax" class="social-link" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="https://x.com/centro_tlaxcala" class="social-link" aria-label="Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        <a href="mailto:contacto@ccltlax.gob.mx" class="social-link" aria-label="Instagram">
                            <i class="bi bi-envelope"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-section">
                    <h4 class="footer-subtitle">Enlaces</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('client.index') }}">Inicio</a></li>
                        <li><a href="{{ route('client.aboutUs') }}">Conocénos</a></li>
                        <li><a href="{{route('client.activities')}}">Actividades</a></li>
                        <li><a href="{{route('client.legal')}}">Transparencia</a></li>
                        <li><a href="{{route('client.contact')}}">Contacto</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h4 class="footer-subtitle">Atención ciudadana</h4>
                    <ul class="footer-links">
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:911"> Emergencias - 911</a>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:+522464620920"> Cruz roja</a>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:+522464640779"> Bomberos</a>
                        </li>
                        <li>
                            <i class="bi bi-telephone"></i>
                            <a href="tel:+522464650500"> PGJE</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer-section">
                    <h4 class="footer-subtitle">Politicas y términos</h4>
                    <ul class="footer-contact" style="padding-left: 0px;">
                        <li>
                            <i class="bi bi-file-lock"></i>
                            <a href="https://drive.google.com/file/d/1GizcckaN3_PFDEIDfG-uAw4wNzu03i_Z/view">Aviso de
                                privacidad de cámaras</a>
                        </li>
                        <li>
                            <i class="bi bi-file-lock"></i>
                            <a href="https://drive.google.com/file/d/1tBhF1cDro_DS9z0m6ItOgHSRHMKNMiCF/view">Aviso
                                de privacidad de Libro de Registro</a>
                        </li>
                        <li>
                            <i class="bi bi-file-lock"></i>
                            <a href="https://drive.google.com/file/d/1CyEn3rMglQU0CNSKTl5VrFYxXueOV2bi/view">Aviso de
                                privacidad simplificado</a>
                        </li>
                        <li>
                            <i class="bi bi-file-lock"></i>
                            <a href="https://drive.google.com/file/d/1w23JfsFxugr2pVS6uHNYhRvtRN7szP3U/view">Aviso de
                                privacidad</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Centro de Conciliación Laboral del Estado de Tlaxcala. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script async defer crossorigin="anonymous"
    src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v18.0"></script>
<script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>
<script src="{{asset('resources/client/js/main.js')}}"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var mapsModal = document.getElementById('mapsModal');
        if (mapsModal) {
            mapsModal.addEventListener('shown.bs.modal', function () {
                var iframe = this.querySelector('iframe');
                if (iframe) {
                    iframe.onerror = function () {
                        console.warn('No se pudo cargar el mapa. Verifica tu conexión.');
                    };
                }
            });
        }
    });
</script>