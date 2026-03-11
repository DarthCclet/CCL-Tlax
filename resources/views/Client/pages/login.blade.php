<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Centro de Conciliación Laboral Tlaxcala</title>
    <link rel="shortcut icon" href="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}"
        type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('resources/client/css/login.css') }}">

</head>

<body>
    <div class="wave-container">
        <div class="wave wave1"></div>
        <div class="wave wave2"></div>
        <div class="wave wave3"></div>
    </div>

    <a href="{{ route('client.index') }}" class="back-button" aria-label="Regresar a inicio">
        <i class="bi bi-arrow-left"></i>
    </a>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div>
                    <a href="{{ route('client.index') }}">
                        <img src="{{ asset('resources/client/images/ccltlax-logo-sin-fondo.png') }}"
                            alt="CCL Tlaxcala Logo" style="width: 135px; height: 60px;">
                    </a>
                </div>
                <div class="logo-text">
                    Centro de Conciliación Laboral<br>del Estado de Tlaxcala
                </div>
            </div>

            <h1>Iniciar sesión</h1>
            <p class="subtitle">Ingresa tus credenciales para acceder al sistema</p>

            <form id="loginForm" novalidate>
                @csrf
                <div class="form-group mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <div class="input-group-custom">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="correo@ejemplo.com" required aria-label="Correo electrónico"
                            autocomplete="email">
                    </div>
                    <small id="email-error" class="text-danger d-block mt-1" style="display: none;"></small>
                </div>

                <div class="form-group mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <div class="input-group-custom position-relative">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••"
                            required required autocomplete="current-password">
                        <button type="button" class="btn btn-link position-absolute end-0 top-0 mt-1 me-2"
                            id="togglePassword" tabindex="-1">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    <small id="password-error" class="text-danger d-block mt-1" style="display: none;"></small>
                </div>
                <button type="submit" class="btn-login w-100">Iniciar sesión</button>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const submitBtn = document.querySelector('.btn-login');
            const emailError = document.getElementById('email-error');
            const passwordError = document.getElementById('password-error');
            const togglePassword = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('toggleIcon');

            togglePassword.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                toggleIcon.classList.toggle('bi-eye');
                toggleIcon.classList.toggle('bi-eye-slash');
            });

            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();

                emailError.style.display = 'none';
                passwordError.style.display = 'none';
                emailInput.classList.remove('is-invalid');
                passwordInput.classList.remove('is-invalid');

                let isValid = true;

                const emailValue = emailInput.value.trim();
                if (!emailValue || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
                    isValid = false;
                    emailError.textContent = 'Por favor, ingresa un correo electrónico válido.';
                    emailError.style.display = 'block';
                    emailInput.classList.add('is-invalid');
                }

                if (passwordInput.value.trim() === '') {
                    isValid = false;
                    passwordError.textContent = 'La contraseña es obligatoria.';
                    passwordError.style.display = 'block';
                    passwordInput.classList.add('is-invalid');
                }

                if (!isValid) return;

                const formData = new FormData(loginForm);
                submitBtn.disabled = true;
                submitBtn.textContent = 'Iniciando...';

                try {
                    const response = await fetch('{{ route("login") }}', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: formData
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw data;
                    }

                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                } catch (errorData) {
                    if (errorData.errors) {
                        if (errorData.errors.email) {
                            emailError.textContent = errorData.errors.email[0];
                            emailError.style.display = 'block';
                            emailInput.classList.add('is-invalid');
                        }
                        if (errorData.errors.password) {
                            passwordError.textContent = errorData.errors.password[0];
                            passwordError.style.display = 'block';
                            passwordInput.classList.add('is-invalid');
                        }
                    } else if (errorData.message) {
                        passwordError.textContent = errorData.message;
                        passwordError.style.display = 'block';
                        passwordInput.classList.add('is-invalid');
                    } else {
                        passwordError.textContent = 'Error inesperado. Intenta de nuevo.';
                        passwordError.style.display = 'block';
                    }
                } finally {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Iniciar Sesión';
                }
            });
        });
    </script>

</body>

</html>