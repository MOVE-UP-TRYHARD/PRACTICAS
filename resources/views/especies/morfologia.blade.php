<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Morfología - {{ $especie['nombre_cientifico'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .header-bg {
            background: linear-gradient(135deg, #0b5f54 0%, #148072 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .morfologia-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
            border: 1px solid #e9ecef;
        }
        .morfologia-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .parte-title-box {
            position: absolute;
            top: -12px;
            left: 15px;
            background: #f8f9fa;
            color: #495057;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.85rem;
            border: 1px solid #dee2e6;
        }
        .parte-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
        }
        .no-image {
            width: 100%;
            height: 250px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            border-radius: 8px 8px 0 0;
        }
        .section-title {
            color: #0b5f54;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .caracteristica-item {
            border-bottom: 1px solid #e9ecef;
            padding: 0.5rem 0;
        }
        .caracteristica-item:last-child {
            border-bottom: none;
        }
        .info-badge {
            background: #e9ecef;
            color: #495057;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .nav-pills .nav-link.active {
            background-color: #0b5f54;
            color: white;
        }
        .nav-pills .nav-link {
            color: #0b5f54;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Incluir navbar si es necesario -->
    <!-- @include('includes.navbar-detalle') -->

    <div class="header-bg">
        <div class="container text-center">
            <h1 class="display-6 fw-bold">Morfología - {{ $especie['nombre_cientifico'] }}</h1>
            <p class="lead mb-0">{{ $especie['nombre_comun'] }}</p>
        </div>
    </div>

    <div class="container my-4">
        <!-- Información general de la especie -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Información de la Especie</h4>
                        <div class="d-flex flex-wrap">
                            <span class="info-badge">
                                <strong>Orden:</strong> {{ $especie['orden'] ?? 'No especificado' }}
                            </span>
                            <span class="info-badge">
                                <strong>Familia:</strong> {{ $especie['familia'] ?? 'No especificada' }}
                            </span>
                            <span class="info-badge">
                                <strong>Género:</strong> {{ $especie['genero'] ?? 'No especificado' }}
                            </span>
                            <span class="info-badge">
                                <strong>Especie:</strong> {{ $especie['especie'] ?? 'No especificada' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navegación por partes morfológicas -->
        <div class="row mb-4">
            <div class="col-12">
                <ul class="nav nav-pills justify-content-center" id="partesTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="cabeza-tab" data-bs-toggle="pill" data-bs-target="#cabeza" type="button" role="tab" aria-controls="cabeza" aria-selected="true">
                            <i class="fas fa-brain me-2"></i>Cabeza
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="torax-tab" data-bs-toggle="pill" data-bs-target="#torax" type="button" role="tab" aria-controls="torax" aria-selected="false">
                            <i class="fas fa-arrows-alt me-2"></i>Tórax
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="abdomen-tab" data-bs-toggle="pill" data-bs-target="#abdomen" type="button" role="tab" aria-controls="abdomen" aria-selected="false">
                            <i class="fas fa-ellipsis-h me-2"></i>Abdomen
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="alas-tab" data-bs-toggle="pill" data-bs-target="#alas" type="button" role="tab" aria-controls="alas" aria-selected="false">
                            <i class="fas fa-feather-alt me-2"></i>Alas
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Contenido de las partes morfológicas -->
        <div class="tab-content" id="partesTabContent">
            <!-- Cabeza -->
            <div class="tab-pane fade show active" id="cabeza" role="tabpanel" aria-labelledby="cabeza-tab">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="morfologia-card h-100">
                            <div class="parte-title-box">
                                Cabeza
                            </div>
                            
                            <div class="card-body">
                                @php
                                    $imagenCabeza = null;
                                    if (isset($especie['morfologia']['cabeza']['imagenes']) && count($especie['morfologia']['cabeza']['imagenes']) > 0) {
                                        $imagenCabeza = $especie['morfologia']['cabeza']['imagenes'][0];
                                    }
                                @endphp

                                @if($imagenCabeza)
                                    <img src="{{ asset('images/' . $imagenCabeza['archivo']) }}" 
                                         class="parte-image"
                                         alt="{{ $imagenCabeza['descripcion'] }}"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imagenModal"
                                         onclick="cambiarImagenModal('{{ asset('images/' . $imagenCabeza['archivo']) }}', '{{ $imagenCabeza['descripcion'] }}')">
                                @else
                                    <div class="no-image">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">Imagen no disponible</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    @if($imagenCabeza && isset($imagenCabeza['detalle_extendido']))
                                        <h6 class="section-title">Descripción:</h6>
                                        <p class="card-text small mb-3">{{ $imagenCabeza['detalle_extendido'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Características de la Cabeza</h5>
                            </div>
                            <div class="card-body">
                                @if(isset($especie['morfologia']['cabeza']))
                                    <div class="caracteristica-item">
                                        <strong>Estructura:</strong> {{ $especie['morfologia']['cabeza']['estructura'] ?? 'No especificada' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Características:</strong> {{ $especie['morfologia']['cabeza']['caracteristicas'] ?? 'No especificadas' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Piezas bucales:</strong> {{ $especie['morfologia']['cabeza']['piezas_bucales'] ?? 'No especificadas' }}
                                    </div>
                                @else
                                    <p class="text-muted">No hay información disponible sobre la cabeza.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tórax -->
            <div class="tab-pane fade" id="torax" role="tabpanel" aria-labelledby="torax-tab">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="morfologia-card h-100">
                            <div class="parte-title-box">
                                Tórax
                            </div>
                            
                            <div class="card-body">
                                @php
                                    $imagenTorax = null;
                                    if (isset($especie['morfologia']['torax']['imagenes']) && count($especie['morfologia']['torax']['imagenes']) > 0) {
                                        $imagenTorax = $especie['morfologia']['torax']['imagenes'][0];
                                    }
                                @endphp

                                @if($imagenTorax)
                                    <img src="{{ asset('images/' . $imagenTorax['archivo']) }}" 
                                         class="parte-image"
                                         alt="{{ $imagenTorax['descripcion'] }}"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imagenModal"
                                         onclick="cambiarImagenModal('{{ asset('images/' . $imagenTorax['archivo']) }}', '{{ $imagenTorax['descripcion'] }}')">
                                @else
                                    <div class="no-image">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">Imagen no disponible</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    @if($imagenTorax && isset($imagenTorax['detalle_extendido']))
                                        <h6 class="section-title">Descripción:</h6>
                                        <p class="card-text small mb-3">{{ $imagenTorax['detalle_extendido'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Características del Tórax</h5>
                            </div>
                            <div class="card-body">
                                @if(isset($especie['morfologia']['torax']))
                                    <div class="caracteristica-item">
                                        <strong>Divisiones:</strong> {{ $especie['morfologia']['torax']['divisiones'] ?? 'No especificadas' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Protórax:</strong> {{ $especie['morfologia']['torax']['protorax'] ?? 'No especificado' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Patas:</strong> {{ $especie['morfologia']['torax']['patas'] ?? 'No especificadas' }}
                                    </div>
                                @else
                                    <p class="text-muted">No hay información disponible sobre el tórax.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Abdomen -->
            <div class="tab-pane fade" id="abdomen" role="tabpanel" aria-labelledby="abdomen-tab">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="morfologia-card h-100">
                            <div class="parte-title-box">
                                Abdomen
                            </div>
                            
                            <div class="card-body">
                                @php
                                    $imagenAbdomen = null;
                                    if (isset($especie['morfologia']['abdomen']['imagenes']) && count($especie['morfologia']['abdomen']['imagenes']) > 0) {
                                        $imagenAbdomen = $especie['morfologia']['abdomen']['imagenes'][0];
                                    }
                                @endphp

                                @if($imagenAbdomen)
                                    <img src="{{ asset('images/' . $imagenAbdomen['archivo']) }}" 
                                         class="parte-image"
                                         alt="{{ $imagenAbdomen['descripcion'] }}"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imagenModal"
                                         onclick="cambiarImagenModal('{{ asset('images/' . $imagenAbdomen['archivo']) }}', '{{ $imagenAbdomen['descripcion'] }}')">
                                @else
                                    <div class="no-image">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">Imagen no disponible</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    @if($imagenAbdomen && isset($imagenAbdomen['detalle_extendido']))
                                        <h6 class="section-title">Descripción:</h6>
                                        <p class="card-text small mb-3">{{ $imagenAbdomen['detalle_extendido'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Características del Abdomen</h5>
                            </div>
                            <div class="card-body">
                                @if(isset($especie['morfologia']['abdomen']))
                                    <div class="caracteristica-item">
                                        <strong>Segmentos:</strong> {{ $especie['morfologia']['abdomen']['segmentos'] ?? 'No especificados' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Apéndices:</strong> {{ $especie['morfologia']['abdomen']['apendices'] ?? 'No especificados' }}
                                    </div>
                                @else
                                    <p class="text-muted">No hay información disponible sobre el abdomen.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alas -->
            <div class="tab-pane fade" id="alas" role="tabpanel" aria-labelledby="alas-tab">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="morfologia-card h-100">
                            <div class="parte-title-box">
                                Alas
                            </div>
                            
                            <div class="card-body">
                                @php
                                    $imagenAlas = null;
                                    if (isset($especie['morfologia']['alas']['imagenes']) && count($especie['morfologia']['alas']['imagenes']) > 0) {
                                        $imagenAlas = $especie['morfologia']['alas']['imagenes'][0];
                                    }
                                @endphp

                                @if($imagenAlas)
                                    <img src="{{ asset('images/' . $imagenAlas['archivo']) }}" 
                                         class="parte-image"
                                         alt="{{ $imagenAlas['descripcion'] }}"
                                         data-bs-toggle="modal" 
                                         data-bs-target="#imagenModal"
                                         onclick="cambiarImagenModal('{{ asset('images/' . $imagenAlas['archivo']) }}', '{{ $imagenAlas['descripcion'] }}')">
                                @else
                                    <div class="no-image">
                                        <div class="text-center">
                                            <i class="fas fa-image fa-2x mb-2"></i>
                                            <p class="mb-0">Imagen no disponible</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-3">
                                    @if($imagenAlas && isset($imagenAlas['detalle_extendido']))
                                        <h6 class="section-title">Descripción:</h6>
                                        <p class="card-text small mb-3">{{ $imagenAlas['detalle_extendido'] }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Características de las Alas</h5>
                            </div>
                            <div class="card-body">
                                @if(isset($especie['morfologia']['alas']))
                                    <div class="caracteristica-item">
                                        <strong>Pares:</strong> {{ $especie['morfologia']['alas']['pares'] ?? 'No especificados' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Tipo:</strong> {{ $especie['morfologia']['alas']['tipo'] ?? 'No especificado' }}
                                    </div>
                                    <div class="caracteristica-item">
                                        <strong>Vuelo:</strong> {{ $especie['morfologia']['alas']['vuelo'] ?? 'No especificado' }}
                                    </div>
                                @else
                                    <p class="text-muted">No hay información disponible sobre las alas.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navegación -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="{{ url('/especie/' . $especie['slug']) }}" class="btn btn-secondary">
                    ← Volver a Detalles
                </a>
                <a href="{{ url('/especie/' . $especie['slug'] . '/metamorfosis') }}" class="btn btn-primary ms-2">
                    Ver Metamorfosis →
                </a>
            </div>
        </div>
    </div>

    <!-- Modal para imágenes -->
    <div class="modal fade" id="imagenModal" tabindex="-1" aria-labelledby="imagenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagenModalLabel">Morfología - {{ $especie['nombre_cientifico'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImagenPrincipal" src="" class="img-fluid rounded" alt="">
                    <div class="mt-3">
                        <small class="text-muted" id="modalDescripcion"></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function cambiarImagenModal(src, descripcion) {
            document.getElementById('modalImagenPrincipal').src = src;
            document.getElementById('modalDescripcion').textContent = descripcion;
        }
    </script>
</body>
</html>