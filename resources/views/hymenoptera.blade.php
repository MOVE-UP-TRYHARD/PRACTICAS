<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hymenoptera</title>
</head>

<body>

    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        @vite('resources/css/includes/lead-header.css')
        <title>Hymenoptera</title>
    </head>

    <body>
        @include('includes.navbar-ordenes')
        <div class="page-header text-center">
            <div class="container">
                <h9 class="lead text-center">HYMENOPTERA</h9>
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
                    <a href="{{ route('especie.detalle', ['especie' => 'Apis_mellifera']) }}" class="orden-link-wrapper">
                        <div class="orden-card p-3 shadow-sm">
                            <div class="card-content">
                                <h3 class="orden-nombre">Apis mellifera </h3>
                            </div>
                            <div class="image-container">
                                <img src="{{ asset('image/Apis mellifera.jpeg') }}" alt="Saltamontes"
                                    class="img-fluid rounded-3">
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                    {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                    <a href="{{ route('especie.detalle', ['especie' => 'Vespa_crabro']) }}" class="orden-link-wrapper">
                        <div class="orden-card p-3 shadow-sm">
                            <div class="card-content">
                                <h3 class="orden-nombre">Vespa crabro </h3>
                            </div>
                            <div class="image-container">
                                <img src="{{ asset('image/Vespa crabro.jpg') }}" alt="Saltamontes"
                                    class="img-fluid rounded-3">
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                    {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                    <a href="{{ route('especie.detalle', ['especie' => 'Formica_rufa']) }}" class="orden-link-wrapper">
                        <div class="orden-card p-3 shadow-sm">
                            <div class="card-content">
                                <h3 class="orden-nombre">Formica rufa </h3>
                            </div>
                            <div class="image-container">
                                <img src="{{ asset('image/Formica rufa.jpg') }}" alt="Saltamontes"
                                    class="img-fluid rounded-3">
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                    {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                    <a href="{{ route('especie.detalle', ['especie' => 'Bombus_terrestris']) }}" class="orden-link-wrapper">
                        <div class="orden-card p-3 shadow-sm">
                            <div class="card-content">
                                <h3 class="orden-nombre">Bombus terrestris </h3>
                            </div>
                            <div class="image-container">
                                <img src="{{ asset('image/Bombus terrestris.jpg') }}" alt="Saltamontes"
                                    class="img-fluid rounded-3">
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col">
                    {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                    {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                    <a href="{{ route('especie.detalle', ['especie' => 'Megascolia_maculata']) }}" class="orden-link-wrapper">
                        <div class="orden-card p-3 shadow-sm">
                            <div class="card-content">
                                <h3 class="orden-nombre">Megascolia maculata </h3>
                            </div>
                            <div class="image-container">
                                <img src="{{ asset('image/Megascolia maculata.jpg') }}" alt="Saltamontes"
                                    class="img-fluid rounded-3">
                            </div>
                        </div>
                    </a>
                </div>
        </section>
    </body>

    </html>

</body>

</html>