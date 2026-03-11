<!DOCTYPE html>
<html lang="es" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Centro de Conciliación Laboral del Estado de Tlaxcala - Sistema institucional">
    <meta name="theme-color" content="#2D5A3D" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#4A9D6F" media="(prefers-color-scheme: dark)">
    <meta property="og:title" content="Centro de Conciliación Laboral del Estado de Tlaxcala">
    <meta property="og:description"
        content="Sistema institucional del Centro de Conciliación Laboral del Estado de Tlaxcala">
    <meta property="og:image"
        content="https://images.unsplash.com/photo-1497366216548-37526070297c?w=1200&h=630&fit=crop">
    <meta property="og:type" content="website">
    <title>@yield('title', 'CCLETLAX')</title>
    <link rel="shortcut icon" href="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{asset('resources/client/css/styles.css')}}" rel="stylesheet">
    <style>
        .text-justify {
            text-align: justify;
        }

        #termsAndConditionsModal a {
            color: #176D5C;
        }

        #termsAndConditionsModal a:hover {
            color: #0f473cff;
        }
    </style>
    @stack('styles')
</head>

<body>
    @include('Client.components.modals.terms-and-conditions')
    @include('Client.components.preloader')
    @include('Client.includes.header')

    @yield('content')

    @include('Client.components.floating-buttons')
    @include('Client.components.modals.location-modal')
    @include('Client.components.modals.facebook-modal')
    @include('Client.components.modals.twitter-modal')
    @include('Client.components.modals.chatboot-modal')

    @include('Client.includes.footer')
    <script src="{{ asset('resources/client/js/announcements.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalElement = document.getElementById('termsAndConditionsModal');
            const modal = new bootstrap.Modal(modalElement);
            const checkbox = document.getElementById('acceptTermsCheckbox');
            const confirmBtn = document.getElementById('confirmTermsBtn');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('{{ route("check-terms") }}')
                .then(response => response.json())
                .then(data => {
                    if (!data.accepted) {
                        modal.show();
                    }
                });

            checkbox.addEventListener('change', function () {
                confirmBtn.disabled = !this.checked;
            });

            confirmBtn.addEventListener('click', function () {
                fetch('{{ route("accept-terms") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            modal.hide();
                            modalElement.addEventListener('hidden.bs.modal', function () {
                                document.body.classList.remove('modal-open');
                                document.body.style.overflow = '';
                                document.body.style.paddingRight = '';

                                const backdrop = document.querySelector('.modal-backdrop');
                                if (backdrop) {
                                    backdrop.remove();
                                }
                            }, { once: true });
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });

            modalElement.addEventListener('hide.bs.modal', function (event) {
                if (!checkbox.checked) {
                    event.preventDefault();
                    event.stopPropagation();
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('floatingToggleBtn');
            const collapseElement = document.getElementById('floatingButtonsCollapse');

            collapseElement.addEventListener('show.bs.collapse', function () {
                toggleBtn.innerHTML = '<i class="bi bi-x-lg"></i>';
                toggleBtn.setAttribute('title', 'Cerrar');
            });

            collapseElement.addEventListener('hide.bs.collapse', function () {
                toggleBtn.innerHTML = '<i class="bi bi-three-dots-vertical"></i>';
                toggleBtn.setAttribute('title', 'Opciones');
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
