<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/includes/lead-header.css')
    <title>lepidoptera</title>
</head>

<body>
    @include('includes.navbar-ordenes')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">LEPIDOPTERA</h9>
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
               <a href="{{ route('especie.detalle', ['especie' => 'Danaus_plexippus']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Danaus plexippus </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Danaus plexippus.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Papilio_machaon']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Papilio machaon  </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Papilio machaon.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Bombyx_mori']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Bombyx mori </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Bombyx mori.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Acherontia_atropos']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Acherontia atropos </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Acherontia atropos.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Vanessa_atalanta']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Vanessa atalanta</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Vanessa atalanta.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>
    </section>
</body>

</html>