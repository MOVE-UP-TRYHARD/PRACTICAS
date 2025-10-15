<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $especie['nombre_cientifico'] }} - Detalles</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/includes/especie-detalle.css')
    <style>
        .clickable-image { 
            cursor: pointer; 
            transition: transform 0.3s ease; 
        }
        .clickable-image:hover { 
            transform: scale(1.02); 
        }
        .mini-img { 
            cursor: pointer; 
            transition: all 0.3s ease; 
            width: 80px; 
            height: 80px; 
            object-fit: cover; 
        }
        .mini-img:hover, .mini-img.active { 
            transform: scale(1.1); 
            border: 2px solid #007bff !important; 
        }
        .btn-partes.active { 
            background-color: #007bff; 
            color: white; 
        }
        .modal-image {
            max-height: 80vh;
            object-fit: contain;
        }
        .modal-miniature {
            width: 60px;
            height: 60px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }
        .modal-miniature:hover,
        .modal-miniature.active {
            border-color: #007bff;
            transform: scale(1.05);
        }
        .anatomy-card {
            width: 120px; 
            cursor: pointer; 
            transition: transform 0.2s;
        }
        .anatomy-card:hover {
            transform: scale(1.03);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
    </style>
</head>

<body class="bg-light">
    @include('includes.navbar-detalle')

    <div class="page-header text-center">
        <div class="container">
            <h9 class="text-center">{{ $especie['nombre_cientifico'] }}</h9>
            <p class="lead text-center">{{ $especie['nombre_comun'] }}</p>
        </div>
    </div>

    <div class="container my-4">
        <div class="row">
            <div class="col-lg-6">
                <!-- IMAGEN PRINCIPAL - AHORA ABRE MODAL -->
                <div class="image-container rounded-3 overflow-hidden shadow-sm">
                    <img src="{{ asset('image/' . $especie['imagen']) }}"
                        class="card-img-top clickable-image"
                        alt="{{ $especie['nombre_cientifico'] }}"
                        data-bs-toggle="modal" 
                        data-bs-target="#imagenModal"
                        onclick="cambiarImagenModal('{{ asset('image/' . $especie['imagen']) }}', '{{ $especie['nombre_cientifico'] }}')">
                    <div class="image-caption p-2 bg-dark">
                        <small>Foto: {{ $especie['nombre_cientifico'] }} - Haz clic para ampliar</small>
                    </div>
                </div>

                <h4 class="mt-4 mb-3">{{ $especie['nombre_comun'] }}</h4>

                <div class="insect-details mb-4">
                    <p><strong>Fecha:</strong> {{ $especie['fecha'] }}</p>
                    <p><strong>Nombre Científico:</strong> <em>{{ $especie['nombre_cientifico'] }}</em></p>
                    <p><strong>Orden:</strong> {{ $especie['orden'] }}</p>
                    <p><strong>Dominio:</strong> {{ $especie['dominio'] }}</p>
                    <p><strong>Reino:</strong> {{ $especie['reino'] }}</p>
                    <p><strong>Filo:</strong> {{ $especie['filo'] }}</p>
                    <p><strong>Clase:</strong> {{ $especie['clase'] }}</p>
                    <p><strong>Familia:</strong> {{ $especie['familia'] }}</p>
                    <p><strong>Genero:</strong> {{ $especie['genero'] }}</p>
                    <p><strong>Especie:</strong> {{ $especie['especie'] }}</p>
                </div>

                <!-- NAVEGACIÓN - ACTUALIZADA CON LAS RUTAS CORRECTAS -->
                <div class="d-flex flex-column">
                    <h2 class="h4 fw-bold mb-4">Morfología</h2>

                    @if(isset($especie['galeria_imagenes']) && count($especie['galeria_imagenes']) > 0)
                        
                        @php
                            // Mapeo de las vistas anatómicas - CORREGIDO
                            $anatomicalViews = [
                                ['label' => 'Cabeza', 'view_key' => 'cabeza'],
                                ['label' => 'Tórax', 'view_key' => 'torax'],
                                ['label' => 'Abdomen', 'view_key' => 'abdomen'],
                                ['label' => 'Patas', 'view_key' => 'patas'],
                                ['label' => 'Alas', 'view_key' => 'alas'],
                                ['label' => 'Anatomía', 'view_key' => 'anatomia']
                            ];
                            
                            // Filtrar imágenes por categoría en lugar de usar índice numérico
                            $imagenesPorCategoria = [];
                            foreach ($especie['galeria_imagenes'] as $imagen) {
                                if (isset($imagen['categoria'])) {
                                    $imagenesPorCategoria[$imagen['categoria']][] = $imagen;
                                }
                            }
                        @endphp

                        <!-- Contenedor principal de las tarjetas de imagen -->
                        <div class="d-flex flex-wrap gap-4">
                            
                           
                        </div>

                        <!-- Botón de Metamorfosis -->
                        <div class="mt-4">
                            <button class="btn btn-outline-primary btn-sm" onclick="irAVista('metamorfosis')">
                                🦋 Ver Metamorfosis Completa
                            </button>
                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="irAVista('morfologia')">
                🔍 Vista Completa de Morfología
            </button>
                        </div>
                        
                    @else
                        <!-- Mensaje si no hay galería de imágenes -->
                        <div class="alert alert-info">
                            <p class="mb-0">No hay imágenes de morfología disponibles para esta especie.</p>
                        </div>
                        
                        <!-- Botones alternativos -->
                        <div class="mt-3">
                            <button class="btn btn-outline-primary btn-sm" onclick="irAVista('metamorfosis')">
                                🦋 Ver Metamorfosis
                            </button>
                            <button class="btn btn-outline-secondary btn-sm ms-2" onclick="irAVista('morfologia')">
                                🔍 Explorar Morfología
                            </button>
                        </div>
                    @endif
                </div>

            </div>

            <div class="col-lg-6">
                <div class="info-card p-4 rounded-3 h-100">
                    <h3 class="fw-bold mb-3">Información Detallada</h3>
                    <div class="descripcion-general">
                        <p class="lead">{{ $especie['descripcion'] }}</p>
                    </div>
                    
            
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA IMAGEN AMPLIADA -->
    <div class="modal fade" id="imagenModal" tabindex="-1" aria-labelledby="imagenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagenModalLabel">{{ $especie['nombre_cientifico'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Imagen principal del modal -->
                    <div class="text-center mb-3">
                        <img id="modalImagenPrincipal" 
                             src="" 
                             class="img-fluid modal-image"
                             alt="">
                        <div class="mt-2">
                            <small class="text-muted" id="modalDescripcion"></small>
                        </div>
                    </div>

                    <!-- Miniaturas de la galería -->
                    @if(isset($especie['galeria_imagenes']) && count($especie['galeria_imagenes']) > 0)
                    
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Función para cambiar la imagen en el modal
        function cambiarImagenModal(src, descripcion, elemento = null) {
            document.getElementById('modalImagenPrincipal').src = src;
            document.getElementById('modalDescripcion').textContent = descripcion;
            
            // Actualizar estado activo de miniaturas
            if (elemento) {
                document.querySelectorAll('.modal-miniature').forEach(img => {
                    img.classList.remove('active');
                });
                elemento.classList.add('active');
            }
        }

        // Inicializar modal con la imagen principal
        document.addEventListener('DOMContentLoaded', function() {
            const imagenPrincipal = '{{ asset('image/' . $especie['imagen']) }}';
            const descripcionPrincipal = '{{ $especie['nombre_cientifico'] }} - Vista principal';
            cambiarImagenModal(imagenPrincipal, descripcionPrincipal);
        });

        // Funciones para navegación - ACTUALIZADAS
        function irAVista(vista) {
            const slugEspecie = '{{ $especie["slug"] }}';
            
            if (vista === 'metamorfosis') {
                window.location.href = `/especie/${slugEspecie}/metamorfosis`;
            } else if (vista === 'morfologia') {
                window.location.href = `/especie/${slugEspecie}/morfologia`;
            } else {
                // Para vistas anatómicas específicas
                window.location.href = `/especie/${slugEspecie}/vista/${vista}`;
            }
        }

        function irAGaleria() {
            const slugEspecie = '{{ $especie["slug"] }}';
            window.location.href = `/especie/${slugEspecie}/galeria`;
        }

        function verImagen(index) {
            const slugEspecie = '{{ $especie["slug"] }}';
            window.location.href = `/galeria/${slugEspecie}/${index}`;
        }

        // Efectos para miniaturas
        document.querySelectorAll('.mini-img').forEach(img => {
            img.addEventListener('click', function() {
                document.querySelectorAll('.mini-img').forEach(i => i.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>