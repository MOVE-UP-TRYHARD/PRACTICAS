<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metamorfosis - {{ $especie['nombre_cientifico'] }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .header-bg {
            background: linear-gradient(135deg, #0b5f54 0%, #148072 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        .etapa-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            margin-bottom: 2rem;
            position: relative;
            border: 1px solid #e9ecef;
        }
        .etapa-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.15);
        }
        .etapa-title-box {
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
        .etapa-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            cursor: pointer;
        }
        .no-image {
            width: 100%;
            height: 200px;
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
        .summary-table th {
            background: #0b5f54;
            color: white;
            text-align: center;
            vertical-align: middle;
        }
        .summary-table td {
            vertical-align: middle;
            text-align: center;
        }
        .etapa-cell {
            font-weight: 600;
            text-align: left !important;
        }
        .descripcion-cell {
            text-align: left !important;
            font-size: 0.85rem;
        }
        .check-mark {
            color: #28a745;
            font-weight: bold;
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
    </style>
</head>
<body class="bg-light">
    @include('includes.navbar-detalle')

    <div class="header-bg">
        <div class="container text-center">
            <h1 class="display-6 fw-bold">Metamorfosis - {{ $especie['nombre_cientifico'] }}</h1>
            <p class="lead mb-0">{{ $especie['nombre_comun'] }}</p>
        </div>
    </div>

    <div class="container my-4">
        <!-- Información general del ciclo -->
        @if(isset($especie['ciclo_vida']))
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Información del Ciclo de Vida</h4>
                        <div class="d-flex flex-wrap">
                            <span class="info-badge">
                                <strong>Tipo:</strong> {{ $especie['ciclo_vida']['tipo_metamorfosis'] }}
                            </span>
                            <span class="info-badge">
                                <strong>Duración:</strong> {{ $especie['ciclo_vida']['duracion_total'] }}
                            </span>
                            <span class="info-badge">
                                <strong>Alimentación:</strong> {{ $especie['ciclo_vida']['habitos_alimenticios'] }}
                            </span>
                            <span class="info-badge">
                                <strong>Orden:</strong> {{ $especie['orden'] }}
                            </span>
                            <span class="info-badge">
                                <strong>Familia:</strong> {{ $especie['familia'] }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <h2 class="text-center mb-4">Etapas de Desarrollo</h2>

        <div class="row">
            @php
                // Usar las etapas definidas en ciclo_vida o mostrar un mensaje si no hay datos
                if (isset($especie['ciclo_vida']['etapas'])) {
                    $etapas = $especie['ciclo_vida']['etapas'];
                } else {
                    $etapas = [];
                }
            @endphp

            @if(count($etapas) > 0)
                @foreach($etapas as $etapaKey => $etapaData)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="etapa-card h-100">
                        <div class="etapa-title-box">
                            {{ ucfirst($etapaKey) }}
                        </div>
                        
                        <div class="card-body">
                            <h5 class="card-title text-center mb-3">{{ ucfirst($etapaKey) }}</h5>
                            
                            @php
                                $imagenEtapa = collect($imagenesMetamorfosis)->first(function($img) use ($etapaKey) {
                                    return str_contains(strtolower($img['archivo']), $etapaKey) || 
                                           str_contains(strtolower($img['descripcion']), $etapaKey);
                                });
                            @endphp

                            @if($imagenEtapa)
                                <img src="{{ asset('image/' . $imagenEtapa['archivo']) }}" 
                                     class="etapa-image"
                                     alt="{{ $imagenEtapa['descripcion'] }}"
                                     data-bs-toggle="modal" 
                                     data-bs-target="#imagenModal"
                                     onclick="cambiarImagenModal('{{ asset('image/' . $imagenEtapa['archivo']) }}', '{{ $imagenEtapa['descripcion'] }}')">
                            @else
                                <div class="no-image">
                                    <div class="text-center">
                                        <i class="fas fa-image fa-2x mb-2"></i>
                                        <p class="mb-0">Imagen no disponible</p>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-3">
                                <h6 class="section-title">Duración:</h6>
                                <p class="card-text small mb-2">{{ $etapaData['duracion'] ?? 'No especificada' }}</p>

                                <h6 class="section-title">Descripción:</h6>
                                <p class="card-text small mb-2">{{ $etapaData['descripcion'] ?? 'Descripción no disponible' }}</p>

                                <h6 class="section-title">Alimentación:</h6>
                                <p class="card-text small mb-2">{{ $etapaData['alimentacion'] ?? 'No especificada' }}</p>

                                <h6 class="section-title">Hábitat:</h6>
                                <p class="card-text small mb-0">{{ $etapaData['habitat'] ?? 'No especificado' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <!-- Mensaje cuando no hay datos de ciclo de vida -->
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h5>Información no disponible</h5>
                        <p class="mb-0">No hay datos específicos del ciclo de vida para esta especie.</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Tabla de Resumen del Ciclo -->
        @if(isset($especie['ciclo_vida']['tabla_ciclo']))
        <div class="row mt-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h4 class="mb-0">Manejo y Control del Ciclo de Vida</h4>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-bordered mb-0 summary-table">
                            <thead>
                                <tr>
                                    <th>Etapa</th>
                                    <th>C</th>
                                    <th>Q</th>
                                    <th>B</th>
                                    <th>M</th>
                                    <th>Descripción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($especie['ciclo_vida']['tabla_ciclo'] as $etapa => $datos)
                                <tr>
                                    <td class="etapa-cell">{{ ucfirst($etapa) }}</td>
                                    <td class="{{ $datos['C'] === 'X' ? 'check-mark' : '' }}">{{ $datos['C'] }}</td>
                                    <td class="{{ $datos['Q'] === 'X' ? 'check-mark' : '' }}">{{ $datos['Q'] }}</td>
                                    <td class="{{ $datos['B'] === 'X' ? 'check-mark' : '' }}">{{ $datos['B'] }}</td>
                                    <td class="{{ $datos['M'] === 'X' ? 'check-mark' : '' }}">{{ $datos['M'] }}</td>
                                    <td class="descripcion-cell">{{ $datos['descripcion'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Información Adicional -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Alimentación</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            @if(isset($especie['dieta']))
                                {{ $especie['dieta'] }}
                            @else
                                Información sobre alimentación no disponible.
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Hábitat</h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">
                            @if(isset($especie['habitat']))
                                {{ $especie['habitat'] }}
                            @else
                                Información sobre hábitat no disponible.
                            @endif
                        </p>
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
                <a href="{{ url('/especie/' . $especie['slug'] . '/morfologia') }}" class="btn btn-primary ms-2">
                    Ver Morfología →
                </a>
            </div>
        </div>
    </div>

    <!-- Modal para imágenes -->
    <div class="modal fade" id="imagenModal" tabindex="-1" aria-labelledby="imagenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imagenModalLabel">Metamorfosis - {{ $especie['nombre_cientifico'] }}</h5>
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