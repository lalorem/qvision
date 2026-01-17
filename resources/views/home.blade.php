@extends('layouts.app')

@section('content')

<section class="novedades-section">

    <h2 class="novedades-title">Novedades</h2>

    <div class="novedades-grid">

        <!-- Card grande -->
        <div class="card card-big">
            <img src="img/novedad1.jpg">
            <div class="card-content">
                <h3>Título principal</h3>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                </p>
            </div>
        </div>

        <!-- Cards pequeñas -->
        <div class="card">
            <img src="img/novedad2.jpg">
            <div class="card-content">
                <h3>Novedad</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            </div>
        </div>

        <div class="card">
            <img src="img/novedad3.jpg">
            <div class="card-content">
                <h3>Novedad</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            </div>
        </div>

        <div class="card">
            <img src="img/novedad4.jpg">
            <div class="card-content">
                <h3>Novedad</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            </div>
        </div>

        <div class="card">
            <img src="img/novedad5.jpg">
            <div class="card-content">
                <h3>Novedad</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
            </div>
        </div>

    </div>

    </section>

    <section class="aliados">

    <h2>Aliados</h2>
    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Molestias, reprehenderit. Lorem ipsum dolor sit amet consectetur.</p>

    <div class="aliados-logos">

        <img src="img/certiprof.jpg" alt="aliado">
        <img src="img/arcitura.png" alt="aliado">
        <img src="img/formarte.png" alt="aliado">
        <img src="img/credly.jpg" alt="aliado">
        <img src="img/scrumstudy.jpg" alt="aliado">
        <img src="img/intersoftware.jpg" alt="aliado">
        <img src="img/brightest.png" alt="aliado">
        <img src="img/sena.png" alt="aliado">
    </div>

</section>

<section class="registro-section">
    <div class="registro-container">
        <div class="registro-img">
            <div class="marco-decorativo">
                <img src="img/registro.jpg" alt="registro">
            </div>
        </div>

        <div class="registro-form">
            <h2>Regístrate</h2>

@if ($errors->any())
<div class="alert alert-danger">
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
</div>
@endif

            <form method="POST" action="{{ route('registro.usuario') }}">
                @csrf
                <div class="input-group">
                    <label>Nombre</label>
                    <input type="text" name="nombre" id="nombre">
                </div>

                <div class="input-group">
                    <label>Apellidos</label>
                    <input type="text" name="apellido" id="apellido">
                </div>

                <div class="input-group">
                    <label>Correo electrónico</label>
                    <input type="email" name="email" id="email">
                </div>

                <div class="input-group">
    <label for="password">Contraseña</label>
    <div class="password-wrapper">
        <input type="password" name="password" id="password">
        <i class="fa-solid fa-eye toggle-password" data-target="password"></i>
    </div>
</div>

<div class="input-group">
    <label for="password_confirmation">Confirmar contraseña</label>
    <div class="password-wrapper">
        <input type="password" name="password_confirmation" id="password_confirmation">
        <i class="fa-solid fa-eye toggle-password" data-target="password_confirmation"></i>
    </div>
</div>


                <div class="checkbox-group">
                    <label class="checkbox-item">
                        <input type="checkbox" id="check1">
                        <span>Acepto <strong>términos y condiciones</strong></span>
                    </label>
                    <label class="checkbox-item">
                        <input type="checkbox" id="check2">
                        <span>Acepto <strong>Política de tratamiento de datos</strong></span>
                    </label>
                </div>

                <button type="submit" id="btnRegistro" disabled style="opacity: 0.5; cursor: not-allowed;">
    Registrarse
</button>
            </form>
        </div>
    </div>
</section>


@endsection
