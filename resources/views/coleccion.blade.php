<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ordenes insectos</title>
    @vite('resources/css/coleccion.css')
</head>

<body>
    @include('includes.navbar-coleccion')
    <div class="page-header text-center">
        <div class="container">
            <h9 class="lead text-center">ORDENES DE INSECTOS</h9>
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
                <a href="{{ route('orthoptera') }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="image-container">
                            <img src="{{ asset('image/langosta.jpg') }}" alt="Saltamontes" class="img-fluid rounded-3">
                        </div>
                        <div class="card-content">
                            <h3 class="orden-nombre">Orthoptera</h3>
                            <p class="orden-ejemplos">Saltamontes, grillo y cucarachas</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Tarjeta 2: Hemiptera --}}
            <div class="col">
                <a href="{{ route('hemiptera') }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="image-container">
                            {{-- Reemplaza 'imagen-hemiptera.jpg' con la ruta real de tu imagen --}}
                            <img src="{{ asset('image/heteropetra.jpg') }}" alt="Chinche" class="img-fluid rounded-3">
                        </div>
                        <div class="card-content">
                            <h3 class="orden-nombre">Hemiptera</h3>
                            <p class="orden-ejemplos">Chinches</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Tarjeta 3: Hymenoptera --}}
            <div class="col">
                <a href="{{ route('hymenoptera') }}" class="orden-link-wrapper">
                    <div class="orden-card p-3 shadow-sm">
                        <div class="image-container">
                            {{-- Reemplaza 'imagen-hymenoptera.jpg' con la ruta real de tu imagen --}}
                            <img src="{{ asset('image/avispa.png') }}" alt="Avispa" class="img-fluid rounded-3">
                        </div>
                        <div class="card-content">
                            <h3 class="orden-nombre">Hymenoptera</h3>
                            <p class="orden-ejemplos">Abejas, avispas y hormigas</p>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Tarjeta 4: Coleoptera --}}
             <div class="col">
                <a href="{{ route('coleoptera') }}" class="orden-link-wrapper">
                <div class="orden-card p-3 shadow-sm">
                    <div class="image-container">
                        {{-- Reemplaza 'imagen-lepidoptera.jpg' con la ruta real de tu imagen --}}
                        <img src="{{ asset('image/coleoptera.jpg') }}" alt="Mariposa" class="img-fluid rounded-3">
                    </div>
                    <div class="card-content">
                        <h3 class="orden-nombre">Coleoptera</h3>
                        <p class="orden-ejemplos">Escarabajos</p>
                    </div>
                </div>
                </a>
            </div>

            {{-- Tarjeta 5: Lepidoptera --}}
            <div class="col">
                <a href="{{ route('lepidoptera') }}" class="orden-link-wrapper">
                <div class="orden-card p-3 shadow-sm">
                    <div class="image-container">
                        {{-- Reemplaza 'imagen-lepidoptera.jpg' con la ruta real de tu imagen --}}
                        <img src="{{ asset('image/lepidoctera.jpg') }}" alt="Mariposa" class="img-fluid rounded-3">
                    </div>
                    <div class="card-content">
                        <h3 class="orden-nombre">Lepidoptera</h3>
                        <p class="orden-ejemplos">Mariposas y polillas</p>
                    </div>
                </div>
                </a>
            </div>

            {{-- Tarjeta 6: Diptera --}}
            <div class="col">
                <a href="{{ route('diptera') }}" class="orden-link-wrapper">
            <div class=" orden-card p-3 shadow-sm">
                    <div class="image-container">
                        {{-- Reemplaza 'imagen-diptera.jpg' con la ruta real de tu imagen --}}
                        <img src="{{ asset('image/diptera.jpg') }}" alt="Mosca" class="img-fluid rounded-3">
                    </div>
                    <div class="card-content">
                        <h3 class="orden-nombre">Diptera</h3>
                        <p class="orden-ejemplos">Moscas y mosquitos</p>
                    </div>
            </div>
            </a>
        </div>

        <div class="navbar-nuevo" id="navbarNuevo">
    <div class="navbar-buttons-nuevo">
        <a href="{{ route('nueva-especie') }}" class="btn-outline-nuevo">Nueva especie</a>
    </div>
</div>
        </div>
    </section>
    {{-- @include('includes.footer-coleccion')--}}
</body>

</html>