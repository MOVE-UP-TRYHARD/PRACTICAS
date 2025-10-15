<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/includes/lead-header.css')
    <title>diptera</title>
</head>

<body>
    @include('includes.navbar-ordenes')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">DIPTERA</h9>
        </div>
    </div>
    <section class="ordenes-insectos-section container py-5">

        {{-- Título principal --}}

        <p class="introduccion-ordenes lead mb-5">
            Los insectos se clasifican en diversos órdenes, cada uno con características únicas y adaptaciones 
            extraordinarias que les han permitido conquistar prácticamente todos los hábitats de la Tierra.
        </p>

        {{-- Contenedor de la cuadrícula de órdenes --}}
        <div class="tarjetas">

            {{-- Tarjeta 1: Orthoptera --}}
            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                 <a href="{{ route('especie.detalle', ['especie' => 'Musca_domestica']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Musca domestica </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Musca domestica.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Culex_pipiens']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Culex pipiens   </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Culex pipiens.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Drosophila_melanogaster']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Drosophila melanogaster </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Drosophila melanogaster.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Tipula_oleracea']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Tipula oleracea </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Tipula oleracea.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Tabanus_bovinus']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Tabanus bovinus</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Tabanus bovinus.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>
    </section>
</body>

</html>