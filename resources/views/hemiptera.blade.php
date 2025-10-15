<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/includes/lead-header.css')
    <title>hemiptera</title>
</head>

<body>
       @include('includes.navbar-ordenes')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">HEMIPTERA</h9>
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
                <a href="{{ route('especie.detalle', ['especie' => 'Cicada_orni']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Cicada orni </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Cicada orni.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Graphosoma_italicum']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Graphosoma italicum  </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Graphosoma italicum.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Nezara_viridula']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Nezara viridula  </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Nezara viridula.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Aphis_gossypii']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Aphis gossypii  </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Aphis gossypii.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Gerris_lacustris']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Gerris lacustris</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Gerris lacustris.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>
    </section>
</body>

</html>