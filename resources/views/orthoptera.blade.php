<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/includes/lead-header.css')
    <title>Orthoptera</title>
</head>

<body>
    @include('includes.navbar-ordenes')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">ORTHOPTERA</h9>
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
               <a href="{{ route('especie.detalle', ['especie' => 'Gryllus_campestris']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Gryllus campestris</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Gryllus campestris.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Locusta_migratoria']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Locusta migratoria </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Locusta migratoria.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Schistocerca_americana']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Schistocerca americana</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Schistocerca americana.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Tettigonia_viridissima']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Tettigonia viridissima</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Tettigonia viridissima.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Caelifera']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Caelifera</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Caelifera.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>
    </section>
</body>

</html>