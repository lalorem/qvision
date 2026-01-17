<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi proyecto</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>
<body>

<header class="hero">

    <div class="hero-overlay"></div>

    <nav class="navbar hero-navbar">
        <div class="nav-left">
            <img src="https://izyacademy.com//wp-content/uploads/2024/03/logo_actualizado.png" class="logo">

            <ul class="nav-menu">
                <a href="{{ url('/') }}">Inicio</a>

                <li class="dropdown">
                    <a href="{{ url('/rutas-formacion') }}">Rutas de formación ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="#">Científico De Datos</a></li>
                        <li><a href="#">Ruta de Formación En .NET</a></li>
                        <li><a href="#">Ruta de Formación En Automatización</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#">Cursos ▾</a>
                    <ul class="dropdown-menu">
                        <li><a href="#">Frontend</a></li>
                        <li><a href="#">Backend</a></li>
                    </ul>
                </li>

                <li><a href="#">Quiénes somos</a></li>
            </ul>
        </div>

        <div class="nav-right user-area">
    @guest
        <a href="#" onclick="openLogin()" class="login-link">
            <i class="fa-solid fa-user"></i>
            <span>Iniciar sesión</span>
        </a>
    @else
        <span class="user-name">
            <i class="fa-solid fa-user-circle"></i>
            Hola, {{ Auth::user()->nombre }}
        </span>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket"></i>
                Cerrar sesión
            </button>
        </form>
    @endguest

    <span class="search-icon">
        <i class="fa-solid fa-magnifying-glass"></i>
    </span>
</div>

    <div class="menu-toggle">☰</div>
</div>

    </nav>

    <div class="hero-content">
    <h1>Continúa tu formación con IzyAcademy</h1>
    <p>Te ofrecemos una experiencia de aprendizaje basada en proyectos, 
        apoyada en el uso de recursos interactivos para que tu aprendizaje sea efectivo.</p>
</div>

</header>
<!-- CONTENIDO DINÁMICO -->
@yield('content')

<!-- MODAL LOGIN -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeLogin()">&times;</span>
        <h2>Inicie sesión en su cuenta</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="email" name="email" placeholder="Correo electrónico" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Ingresar</button>
        </form>
    </div>
</div>


<footer class="footer">
    <div class="footer-container">
        <div class="footer-col">
            <h4>Contáctanos</h4>
            <p>E-mail: comercial@qvision.us</p>
            <p>WhatsApp +300 255 02 65</p>
            <p><a href="#">Comunícate con nosotros</a></p>
        </div>

        <div class="footer-col">
            <h4>Categorías de Cursos</h4>
            <ul>
                <li><a href="#">Desarrollo</a></li>
                <li><a href="#">Metodología de Pruebas</a></li>
                <li><a href="#">Pruebas Funcionales</a></li>
                <li><a href="#">Pruebas No Funcionales</a></li>
                <li><a href="#">DevOps</a></li>
                <li><a href="#">Cloud</a></li>
                <li><a href="#">Automatización</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Certificaciones</h4>
            <ul>
                <li><a href="#">Scrum Master</a></li>
                <li><a href="#">Scrum Product Owner</a></li>
                <li><a href="#">Scrum Developer</a></li>
                <li><a href="#">Agile Coach</a></li>
                <li><a href="#">Design Thinking</a></li>
                <li><a href="#">Kanban</a></li>
                <li><a href="#">OKR</a></li>
                <li><a href="#">DevOps</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Q-Vision Technologies</h4>
            <ul>
                <li><a href="#">Desarrollo de Software</a></li>
                <li><a href="#">Aseguramiento de Calidad</a></li>
                <li><a href="#">Automatización de Procesos con RPA</a></li>
                <li><a href="#">Talento TI</a></li>
                <li><a href="#">Gestión Inteligente de Datos</a></li>
            </ul>
        </div>

        <div class="footer-col">
            <h4>Soporte</h4>
            <p>Si tienes inconvenientes o dudas, contáctanos al correo</p>
            <p><strong>izyacademy@qvision.us</strong></p>
        </div>
    </div>

    <div class="footer-legal">
        <div class="legal-container">
            <div class="legal-brand">
                <img src="https://izyacademy.com//wp-content/uploads/2024/03/logo_actualizado.png" alt="Izy Logo" class="footer-logo-small">
            </div>
            
            <div class="legal-links">
                <a href="#">Términos y Condiciones</a>
                <span>-</span>
                <a href="#">Política Tratamiento de Datos</a>
            </div>
            
            <div class="footer-socials">
                <a href="https://www.facebook.com/izyacademyqv/"><i class="fab fa-facebook-f"></i></a>
                <a href="https://x.com/izy_academy/status/1557819234297778178"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com/izy_academy/"><i class="fab fa-instagram"></i></a>
                <a href="https://co.linkedin.com/company/izy-academy"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <div class="footer-copyright">
        Copyright © 2023 IzyAcademy Marca Registrada By Qvision Technologies.
    </div>
</footer>


<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
