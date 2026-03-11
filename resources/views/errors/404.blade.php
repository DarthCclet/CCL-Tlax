<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #f8faf9 0%, #e8f2ef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: #2c3e50;
            overflow-x: hidden;
        }

        .container {
            max-width: 500px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .icon-wrapper {
            margin-bottom: 2.5rem;
            position: relative;
            display: inline-block;
        }

        .icon-circle {
            width: 140px;
            height: 140px;
            background: linear-gradient(135deg, #125B4D 0%, #1a7a68 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 20px 60px rgba(18, 91, 77, 0.25);
            animation: pulse 2s ease-in-out infinite;
            position: relative;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 20px 60px rgba(18, 91, 77, 0.25);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 25px 70px rgba(18, 91, 77, 0.35);
            }
        }

        .icon-circle::before {
            content: '';
            position: absolute;
            inset: -10px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(18, 91, 77, 0.1) 0%, rgba(26, 122, 104, 0.1) 100%);
            z-index: -1;
            animation: rotate 8s linear infinite;
        }

        @keyframes rotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .lock-icon {
            width: 70px;
            height: 70px;
            fill: white;
            animation: lockShake 3s ease-in-out infinite;
        }

        @keyframes lockShake {

            0%,
            100% {
                transform: rotate(0deg);
            }

            25% {
                transform: rotate(-5deg);
            }

            75% {
                transform: rotate(5deg);
            }
        }

        .error-code {
            font-size: 5rem;
            font-weight: 700;
            color: #125B4D;
            margin-bottom: 1rem;
            letter-spacing: -2px;
            line-height: 1;
        }

        .error-title {
            font-size: 1.75rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }

        .error-message {
            font-size: 1.05rem;
            color: #64748b;
            margin-bottom: 2.5rem;
            line-height: 1.6;
            font-weight: 300;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #125B4D 0%, #1a7a68 100%);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(18, 91, 77, 0.3);
            border: none;
            cursor: pointer;
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(18, 91, 77, 0.4);
        }

        .btn-home:active {
            transform: translateY(0);
        }

        .arrow-icon {
            width: 20px;
            height: 20px;
            fill: white;
            transition: transform 0.3s ease;
        }

        .btn-home:hover .arrow-icon {
            transform: translateX(-4px);
        }

        @media (max-width: 640px) {
            .error-code {
                font-size: 4rem;
            }

            .error-title {
                font-size: 1.5rem;
            }

            .error-message {
                font-size: 1rem;
            }

            .icon-circle {
                width: 120px;
                height: 120px;
            }

            .lock-icon {
                width: 60px;
                height: 60px;
            }

            .btn-home {
                padding: 0.875rem 2rem;
                font-size: 0.95rem;
            }
        }

        @media (max-width: 400px) {
            .error-code {
                font-size: 3.5rem;
            }

            .error-title {
                font-size: 1.25rem;
            }

            .icon-circle {
                width: 100px;
                height: 100px;
            }

            .lock-icon {
                width: 50px;
                height: 50px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="icon-wrapper">
            <div class="icon-circle">
                <svg class="error-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0016 9.5 6.5 6.5 0 109.5 16a6.471 6.471 0 004.23-1.57l.27.28v.79l5 5L20.49 19l-5-5zm-6 0C8.01 14 6 11.99 6 9.5S8.01 5 10.5 5 15 7.01 15 9.5 12.99 14 10.5 14z" />
                </svg>
            </div>
        </div>

        <div class="error-code">404</div>
        <h1 class="error-title">Página no encontrada</h1>
        <p class="error-message">Esta página puede que no exista o se haya cambiado de ruta. Por favor verifica la ruta
            y si consideras que se trata de un error, vuelve pronto, tal vez está momentaneamente deshabilitada.</p>

        <a href="/" class="btn-home">
            <svg class="arrow-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" />
            </svg>
            Volver al Inicio
        </a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.querySelector('.container');
            const iconCircle = document.querySelector('.icon-circle');

            document.addEventListener('mousemove', function (e) {
                const x = (e.clientX / window.innerWidth - 0.5) * 20;
                const y = (e.clientY / window.innerHeight - 0.5) * 20;

                container.style.transform = `perspective(1000px) rotateY(${x}deg) rotateX(${-y}deg)`;
            });

            iconCircle.addEventListener('mouseenter', function () {
                this.style.transform = 'scale(1.1)';
            });

            iconCircle.addEventListener('mouseleave', function () {
                this.style.transform = 'scale(1)';
            });
        });
    </script>
</body>

</html>