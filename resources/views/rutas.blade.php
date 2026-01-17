@extends('layouts.app')

@section('content')

<section class="rutas-section">

    <h2 class="rutas-title">Aprende a construir</h2>

    <div class="rutas-circulos">

        <div class="ruta-item">
            <img src="img/ruta1.jpg">
            <p>Apliaciones Web</p>
        </div>

        <div class="ruta-item">
            <img src="img/ruta2.jpg">
            <p>Web API</p>
        </div>

        <div class="ruta-item">
            <img src="img/ruta3.jpg">
            <p>Aplicaciones Seguras</p>
        </div>

    </div>

</section>

<!-- PARALLAX -->

<section class="parallax-wrapper">

    <div class="parallax-card">
        <div class="parallax-overlay"></div>

        <div class="parallax-content">
            <h2 class="parallax-h2">ASP .NET, El framework de desarrolloweb que permite crear aplicaciones web potentes,
                 seguras y estables de manera rápida y eficiente.</h2>
            <h1 class="parallax-h1">COMIENZA TU VIAJE PARA CONVERTIRTE EN DESARROLADOR</h1>
        </div>
    </div>

</section>


@endsection
