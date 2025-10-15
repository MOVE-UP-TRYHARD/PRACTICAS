<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/includes/lead-header.css')
    <title>coleoptera</title>
</head>

<body>
    @include('includes.navbar-ordenes')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">COLEOPTERA</h9>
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
                <a href="{{ route('especie.detalle', ['especie' => 'Lucanus_cervus']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Lucanus cervus </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Lucanus cervus.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
               <a href="{{ route('especie.detalle', ['especie' => 'Coccinella_septempunctata']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Coccinella septempunctata   </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Coccinella septempunctata.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Cetonia_aurata']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Cetonia aurata  </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Cetonia aurata.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Necrophorus_vespillo']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Necrophorus vespillo </h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Necrophorus vespillo.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>

            <div class="col">
                {{-- 1. ENVOLVEMOS TODA LA TARJETA EN UN ENLACE <a> --}}
                {{-- Debes reemplazar 'ruta.a.orthoptera' con la URL real de la página de Orthoptera --}}
                <a href="{{ route('especie.detalle', ['especie' => 'Carabus_violaceus']) }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="card-content">
                            <h3 class="orden-nombre">Carabus violaceus</h3>
                        </div>
                        <div class="image-container">
                            <img src="{{ asset('image/Carabus violaceus.jpeg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                    </div>
                </a>
            </div>
    </section>
</body>

</html>